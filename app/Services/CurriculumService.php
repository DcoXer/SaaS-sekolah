<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\AssessmentComponent;
use App\Models\Classroom;
use App\Models\TeacherSubject;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CurriculumService
{
    public function activeYear(int $id): AcademicYear
    {
        $year = AcademicYear::lockForUpdate()->findOrFail($id);
        if (! $year->isActive()) {
            throw ValidationException::withMessages(['year' => 'Tahun ajaran sudah berubah. Muat ulang halaman.']);
        }

        return $year;
    }

    public function inherit(Classroom $room): void
    {
        $ids = DB::table('grade_subjects')->where('academic_year_id', $room->academic_year_id)
            ->where('grade', $room->grade)->pluck('subject_id');
        foreach ($ids as $id) {
            TeacherSubject::firstOrCreate([
                'academic_year_id' => $room->academic_year_id, 'classroom_id' => $room->id, 'subject_id' => $id,
            ], ['teacher_id' => $room->grade <= 3 ? $room->homeroom_teacher_id : null]);
        }
    }

    public function save(int $yearId, int $grade, array $subjects, array $original): void
    {
        DB::transaction(function () use ($yearId, $grade, $subjects, $original) {
            $this->activeYear($yearId);
            $query = DB::table('grade_subjects')->where('academic_year_id', $yearId)->where('grade', $grade);
            $current = $query->pluck('subject_id')->all();
            if (array_diff($current, $original) || array_diff($original, $current)) {
                throw ValidationException::withMessages(['subjects' => 'Kurikulum sudah berubah. Muat ulang sebelum menyimpan.']);
            }
            $rooms = Classroom::where('academic_year_id', $yearId)->where('grade', $grade)->get();
            $removed = array_diff($current, $subjects);
            if ($removed) {
                $assignments = TeacherSubject::where('academic_year_id', $yearId)->whereIn('classroom_id', $rooms->modelKeys())->whereIn('subject_id', $removed);
                if (AssessmentComponent::where('academic_year_id', $yearId)->whereIn('classroom_id', $rooms->modelKeys())->whereIn('subject_id', $removed)->exists()) {
                    throw ValidationException::withMessages(['subjects' => 'Mapel dengan komponen penilaian harus tetap dipilih agar nilai dan rapor tersimpan.']);
                }
                $assignments->delete();
                (clone $query)->whereIn('subject_id', $removed)->delete();
            }
            foreach (array_diff($subjects, $current) as $id) {
                DB::table('grade_subjects')->insert(['academic_year_id' => $yearId, 'grade' => $grade, 'subject_id' => $id]);
            }
            foreach ($rooms as $room) {
                $this->inherit($room);
            }
        });
    }

    public function copyPrevious(int $yearId): void
    {
        DB::transaction(function () use ($yearId) {
            $year = $this->activeYear($yearId);
            $previous = AcademicYear::whereDate('start_date', '<', $year->start_date->toDateString())->latest('start_date')->first();
            $rows = DB::table('grade_subjects')->where('academic_year_id', $previous?->id)->get();
            if ($rows->isEmpty()) {
                throw ValidationException::withMessages(['copy' => 'Tahun sebelumnya belum memiliki kurikulum.']);
            }
            foreach ($rows->groupBy('grade') as $grade => $group) {
                $current = DB::table('grade_subjects')->where('academic_year_id', $yearId)->where('grade', $grade)->pluck('subject_id')->all();
                $this->save($yearId, $grade, array_unique(array_merge($current, $group->pluck('subject_id')->all())), $current);
            }
        });
    }
}
