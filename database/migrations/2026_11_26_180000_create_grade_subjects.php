<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_subjects', function (Blueprint $table) {
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('grade');
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->primary(['academic_year_id', 'grade', 'subject_id']);
        });

        DB::transaction(function () {
            foreach (['teacher_subjects', 'assessment_components'] as $table) {
                $rows = DB::table($table.' as source')->join('classrooms as c', 'c.id', '=', 'source.classroom_id')
                    ->whereColumn('c.academic_year_id', 'source.academic_year_id')
                    ->distinct()->get(['c.academic_year_id', 'c.grade', 'source.subject_id']);
                foreach ($rows as $row) {
                    DB::table('grade_subjects')->insertOrIgnore((array) $row);
                }
            }
            // Keep completed years exactly as recorded. Only fill gaps in the current year.
            foreach (DB::table('classrooms')->join('academic_years', 'academic_years.id', '=', 'classrooms.academic_year_id')
                ->where('academic_years.status', 'active')->get(['classrooms.*']) as $room) {
                foreach (DB::table('grade_subjects')->where('academic_year_id', $room->academic_year_id)->where('grade', $room->grade)->pluck('subject_id') as $subject) {
                    $key = ['academic_year_id' => $room->academic_year_id, 'classroom_id' => $room->id, 'subject_id' => $subject];
                    if (! DB::table('teacher_subjects')->where($key)->exists()) {
                        DB::table('teacher_subjects')->insert($key + ['teacher_id' => $room->grade <= 3 ? $room->homeroom_teacher_id : null, 'created_at' => now(), 'updated_at' => now()]);
                    }
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_subjects');
    }
};
