<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use Illuminate\Database\Eloquent\Collection;

class TeacherSubjectService
{
    public function getByClassroom(Classroom $classroom): Collection
    {
        return TeacherSubject::with(['teacher.user', 'subject'])
                             ->where('classroom_id', $classroom->id)
                             ->get();
    }

    public function getByTeacher(Teacher $teacher): Collection
    {
        $activeYearId = AcademicYear::where('status', 'active')->value('id');

        return TeacherSubject::with(['subject', 'classroom', 'academicYear'])
                             ->where('teacher_id', $teacher->id)
                             ->where('academic_year_id', $activeYearId)
                             ->get();
    }

    public function getByAcademicYear(AcademicYear $academicYear): Collection
    {
        return TeacherSubject::with(['teacher.user', 'subject', 'classroom'])
                             ->where('academic_year_id', $academicYear->id)
                             ->get();
    }

    public function assign(array $data): TeacherSubject
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($data) {
            $year = app(CurriculumService::class)->activeYear($data['academic_year_id']);
            $room = Classroom::where('academic_year_id', $year->id)->findOrFail($data['classroom_id']);
            $subject = \App\Models\Subject::findOrFail($data['subject_id']);
            $assignment = $room->teacherSubjects()->where('academic_year_id', $year->id)->where('subject_id', $subject->id)->first();
            if (!$assignment) {
                throw \Illuminate\Validation\ValidationException::withMessages(['subject_id' => 'Pilih mapel dari kurikulum tingkat ini.']);
            }
            $teacher = Teacher::findOrFail($data['teacher_id']);
            $service = app(ClassroomService::class);
            if ($room->grade <= 3) {
                $service->assignGuruKelas($room, $teacher, $year);
            } else {
                $service->assignSubjectTeacher($room, $subject, $teacher, $year);
            }
            return $assignment->refresh();
        });
    }

    public function unassign(TeacherSubject $teacherSubject): void
    {
        abort_unless($teacherSubject->academicYear->isActive() && $teacherSubject->classroom->grade >= 4, 422);
        $teacherSubject->update(['teacher_id' => null]);
    }

    public function syncClassroom(Classroom $classroom, int $academicYearId, array $assignments): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($classroom, $academicYearId, $assignments) {
            app(CurriculumService::class)->activeYear($academicYearId);
            abort_unless($classroom->academic_year_id == $academicYearId && $classroom->grade >= 4, 422);
            $classroom->teacherSubjects()->where('academic_year_id', $academicYearId)->update(['teacher_id' => null]);
            foreach ($assignments as $assignment) {
                $this->assign(['classroom_id' => $classroom->id, 'academic_year_id' => $academicYearId] + $assignment);
            }
        });
    }
}
