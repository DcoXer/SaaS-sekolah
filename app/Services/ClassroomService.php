<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\StudentClassroom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ClassroomService
{
    public function getAll(): Collection
    {
        return Classroom::with(['academicYear', 'homeroomTeacher.user'])
                        ->latest()
                        ->get();
    }

    public function getByAcademicYear(AcademicYear $academicYear): Collection
    {
        return Classroom::with(['homeroomTeacher.user'])
                        ->where('academic_year_id', $academicYear->id)
                        ->orderBy('grade')
                        ->get();
    }

    public function getById(Classroom $classroom): Classroom
    {
        return $classroom->load([
            'academicYear',
            'homeroomTeacher.user',
            'students' => fn ($students) => $students->wherePivot('academic_year_id', $classroom->academic_year_id),
            'teacherSubjects.teacher.user',
            'teacherSubjects.subject',
        ]);
    }

    public function create(array $data): Classroom
    {
        return DB::transaction(function () use ($data) {
            $curriculum = app(CurriculumService::class);
            $curriculum->activeYear($data['academic_year_id']);
            $room = Classroom::create($data);
            $curriculum->inherit($room);
            return $room;
        });
    }

    public function update(Classroom $classroom, array $data): Classroom
    {
        return DB::transaction(function () use ($classroom, $data) {
            app(CurriculumService::class)->activeYear($classroom->academic_year_id);
            $classroom->refresh();
            if ($classroom->grade != $data['grade'] && ($classroom->students()->exists() || $classroom->teacherSubjects()->exists() || $classroom->homeroom_teacher_id)) {
                throw \Illuminate\Validation\ValidationException::withMessages(['grade' => 'Tingkat rombel sudah digunakan untuk penempatan atau penugasan. Buat rombel baru untuk tingkat lain.']);
            }
            $classroom->update([
                'name'  => $data['name'],
                'grade' => $data['grade'],
            ]);

            app(CurriculumService::class)->inherit($classroom);
            return $classroom->fresh(['academicYear', 'homeroomTeacher.user']);
        });
    }

    public function delete(Classroom $classroom): void
    {
        $classroom->delete();
    }

    public function getAvailableStudents(Classroom $classroom, AcademicYear $academicYear): Collection
    {
        return Student::where('status', 'active')
                      ->where('grade', $classroom->grade)
                      ->whereDoesntHave('classrooms', fn ($rooms) => $rooms->where('classrooms.academic_year_id', $academicYear->id))
                      ->orderBy('name')
                      ->get();
    }

    public function assignStudents(Classroom $classroom, AcademicYear $academicYear, array $studentIds): void
    {
        DB::transaction(function () use ($classroom, $academicYear, $studentIds) {
            $year = AcademicYear::lockForUpdate()->findOrFail($academicYear->id);
            abort_unless($year->isActive() && $year->id == $classroom->academic_year_id, 422, 'Pilih rombel tahun aktif.');
            $eligible = $this->getAvailableStudents($classroom, $year)->modelKeys();
            abort_if(array_diff($studentIds, $eligible) !== [], 422, 'Pilihan siswa sudah berubah. Muat ulang daftar.');
            foreach ($studentIds as $studentId) {
                StudentClassroom::updateOrCreate(
                    ['student_id' => $studentId, 'academic_year_id' => $year->id],
                    ['classroom_id' => $classroom->id]
                );
            }
        });
    }

    public function moveStudents(Classroom $from, Classroom $to, AcademicYear $academicYear, array $studentIds): int
    {
        return DB::transaction(function () use ($from, $to, $academicYear, $studentIds) {
            $studentIds = array_values(array_unique(array_map('intval', $studentIds)));

            if (count($studentIds) === 0) {
                return 0;
            }

            return StudentClassroom::query()
                ->where('academic_year_id', $academicYear->id)
                ->where('classroom_id', $from->id)
                ->whereIn('student_id', $studentIds)
                ->update(['classroom_id' => $to->id]);
        });
    }

    public function removeStudents(Classroom $classroom, AcademicYear $academicYear, array $studentIds): int
    {
        return DB::transaction(function () use ($classroom, $academicYear, $studentIds) {
            $studentIds = array_values(array_unique(array_map('intval', $studentIds)));

            if (count($studentIds) === 0) {
                return 0;
            }

            return StudentClassroom::query()
                ->where('academic_year_id', $academicYear->id)
                ->where('classroom_id', $classroom->id)
                ->whereIn('student_id', $studentIds)
                ->delete();
        });
    }

    // ── Subject Management ────────────────────────────────────────────────────

    public function assignSubjectTeacher(Classroom $classroom, Subject $subject, Teacher $teacher, AcademicYear $academicYear): void
    {
        DB::transaction(function () use ($classroom, $subject, $teacher, $academicYear) {
            app(CurriculumService::class)->activeYear($academicYear->id);
            abort_unless($classroom->academic_year_id == $academicYear->id, 422);
            abort_if($classroom->grade < 4, 422, 'Penugasan guru per mapel hanya untuk kelas 4-6.');
            abort_if(!$teacher->isGuruBidang(), 422, 'Guru ini bukan guru bidang.');

            $assignment = TeacherSubject::where('subject_id', $subject->id)
                           ->where('classroom_id', $classroom->id)
                           ->where('academic_year_id', $academicYear->id)
                           ->first();
            if (!$assignment) {
                throw \Illuminate\Validation\ValidationException::withMessages(['subject_id' => 'Mapel belum terdaftar dalam kurikulum tingkat ini.']);
            }
            $assignment->update(['teacher_id' => $teacher->id]);
        });
    }

    // ── Guru Assignment ───────────────────────────────────────────────────────

    public function assignGuruKelas(Classroom $classroom, Teacher $teacher, AcademicYear $academicYear): void
    {
        DB::transaction(function () use ($classroom, $teacher, $academicYear) {
            app(CurriculumService::class)->activeYear($academicYear->id);
            abort_unless($classroom->academic_year_id == $academicYear->id, 422);
            abort_if($classroom->grade > 3, 422, 'Guru kelas hanya bisa di-assign ke kelas 1-3.');
            abort_if(!$teacher->isGuruKelas(), 422, 'Guru ini bukan guru kelas.');

            $alreadyAssigned = Classroom::where('homeroom_teacher_id', $teacher->id)
                                        ->where('academic_year_id', $academicYear->id)
                                        ->where('id', '!=', $classroom->id)
                                        ->exists();

            abort_if($alreadyAssigned, 422, 'Guru kelas ini sudah di-assign ke kelas lain.');
            $classroom->update(['homeroom_teacher_id' => $teacher->id]);

            // Update semua mapel yang sudah ada di kelas ini ke guru baru
            TeacherSubject::where('classroom_id', $classroom->id)
                           ->where('academic_year_id', $academicYear->id)
                           ->update(['teacher_id' => $teacher->id]);
        });
    }

    public function assignWaliKelas(Classroom $classroom, Teacher $teacher, AcademicYear $academicYear): void
    {
        abort_if($academicYear->status !== 'active', 422, 'Penugasan wali kelas hanya bisa dilakukan pada tahun ajaran yang sedang aktif.');
        abort_if($classroom->grade < 4, 422, 'Wali kelas 4-6 hanya untuk kelas tingkat 4-6.');
        abort_if(!$teacher->isGuruBidang(), 422, 'Wali kelas harus dari guru bidang.');

        $alreadyWaliKelas = Classroom::where('homeroom_teacher_id', $teacher->id)
                                     ->where('academic_year_id', $academicYear->id)
                                     ->whereBetween('grade', [4, 6])
                                     ->where('id', '!=', $classroom->id)
                                     ->exists();

        abort_if($alreadyWaliKelas, 422, 'Guru ini sudah menjadi wali kelas di rombel lain.');

        $classroom->update(['homeroom_teacher_id' => $teacher->id]);
    }

    public function removeAllAssignments(Classroom $classroom, AcademicYear $academicYear): void
    {
        TeacherSubject::where('classroom_id', $classroom->id)
                       ->where('academic_year_id', $academicYear->id)
                       ->update(['teacher_id' => null]);

        $classroom->update(['homeroom_teacher_id' => null]);
    }

    public function getAvailableGuruKelas(AcademicYear $academicYear): Collection
    {
        $assignedIds = Classroom::where('academic_year_id', $academicYear->id)
                                 ->whereBetween('grade', [1, 3])
                                 ->whereNotNull('homeroom_teacher_id')
                                 ->pluck('homeroom_teacher_id');

        return Teacher::where('type', 'guru_kelas')
                      ->whereNotIn('id', $assignedIds)
                      ->with('user')
                      ->get();
    }

    public function getAvailableWaliKelas(Classroom $classroom, AcademicYear $academicYear): Collection
    {
        $assignedIds = Classroom::where('academic_year_id', $academicYear->id)
                                 ->whereBetween('grade', [4, 6])
                                 ->whereNotNull('homeroom_teacher_id')
                                 ->where('id', '!=', $classroom->id)
                                 ->pluck('homeroom_teacher_id');

        return Teacher::where('type', 'guru_bidang')
                      ->whereNotIn('id', $assignedIds)
                      ->with('user')
                      ->get();
    }
}
