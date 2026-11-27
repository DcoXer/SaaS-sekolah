<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AssessmentComponent;
use App\Models\Student;
use App\Models\StudentAssessment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Services\ClassroomService;
use App\Services\ReportCardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CurriculumFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_kelas_inherits_future_subjects_and_field_assignment_rejects_a_mixed_selection(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('operator');
        $this->actingAs($operator);
        $year = AcademicYear::create(['name' => '2025/2026', 'start_date' => '2025-07-01', 'end_date' => '2026-06-30', 'status' => 'active']);
        $subject = Subject::create(['name' => 'Bahasa']);
        $lower = $year->classrooms()->create(['name' => '1A', 'grade' => 1]);
        $upper = $year->classrooms()->create(['name' => '4A', 'grade' => 4]);
        $teacher = Teacher::create(['user_id' => User::factory()->create()->id, 'gender' => 'P', 'type' => 'guru_kelas']);
        app(ClassroomService::class)->assignGuruKelas($lower, $teacher, $year);
        foreach ([1, 4] as $grade) {
            $this->put(route('operator.curriculum.update', [$year, $grade]), ['subjects' => [$subject->id], 'original' => []])->assertSessionHasNoErrors();
        }
        $this->assertDatabaseHas('teacher_subjects', ['classroom_id' => $lower->id, 'subject_id' => $subject->id, 'teacher_id' => $teacher->id]);
        $field = Teacher::create(['user_id' => User::factory()->create()->id, 'gender' => 'P', 'type' => 'guru_bidang']);
        $this->post(route('operator.teacher-subjects.bulk'), ['year' => $year->id, 'subject' => $subject->id, 'teacher' => $field->id,
            'rooms' => [$upper->id, $lower->id]])->assertSessionHasErrors('rooms');
        $this->assertDatabaseHas('teacher_subjects', ['classroom_id' => $upper->id, 'subject_id' => $subject->id, 'teacher_id' => null]);
    }

    public function test_copy_inherits_across_rooms_and_preserves_assessments_and_archive(): void
    {
        $operator = User::factory()->create();
        $operator->assignRole('operator');
        $this->actingAs($operator);
        $old = AcademicYear::create(['name' => '2024/2025', 'start_date' => '2024-07-01', 'end_date' => '2025-06-30', 'status' => 'closed']);
        $year = AcademicYear::create(['name' => '2025/2026', 'start_date' => '2025-07-01', 'end_date' => '2026-06-30', 'status' => 'active']);
        $a = Subject::create(['name' => 'IPA']);
        $b = Subject::create(['name' => 'IPS']);
        DB::table('grade_subjects')->insert(['academic_year_id' => $old->id, 'grade' => 4, 'subject_id' => $a->id]);
        $room = $year->classrooms()->create(['name' => '4A', 'grade' => 4]);
        $settings = route('operator.curriculum.update', [$year, 4]);
        $this->put($settings, ['subjects' => [$b->id], 'original' => []])->assertSessionHasNoErrors();
        $this->post(route('operator.curriculum.copy', $year))->assertSessionHasNoErrors();
        $this->post(route('operator.curriculum.copy', $year))->assertSessionHasNoErrors();
        $this->assertCount(2, $room->teacherSubjects);
        $next = app(ClassroomService::class)->create(['academic_year_id' => $year->id, 'name' => '4B', 'grade' => 4]);
        $this->assertCount(2, $next->teacherSubjects);
        $teacher = Teacher::create(['user_id' => User::factory()->create()->id, 'gender' => 'P', 'type' => 'guru_bidang']);
        $bulk = ['rooms' => [$room->id, $next->id], 'teacher' => $teacher->id, 'subject' => $a->id, 'year' => $year->id];
        $this->post(route('operator.teacher-subjects.bulk'), $bulk)->assertSessionHasNoErrors();
        foreach ([$room, $next] as $r) {
            $this->assertDatabaseHas('teacher_subjects', ['classroom_id' => $r->id, 'subject_id' => $a->id, 'teacher_id' => $teacher->id]);
        }
        $component = AssessmentComponent::create(['academic_year_id' => $year->id, 'classroom_id' => $room->id, 'subject_id' => $a->id, 'name' => 'Ulangan', 'type' => 'numeric', 'semester' => 1, 'ki' => 'ki3', 'weight' => 100]);
        $this->put($settings, ['subjects' => [$b->id], 'original' => [$a->id, $b->id]])->assertSessionHasErrors('subjects');
        $this->assertDatabaseHas('assessment_components', ['id' => $component->id]);
        $this->put($settings, ['subjects' => [], 'original' => []])->assertSessionHasErrors('subjects');
        $this->put(route('operator.curriculum.update', [$old, 4]), ['subjects' => [], 'original' => [$a->id]])->assertSessionHasErrors('year');
        $this->assertDatabaseHas('grade_subjects', ['academic_year_id' => $old->id, 'grade' => 4, 'subject_id' => $a->id]);
        $this->put($settings, ['subjects' => [$a->id], 'original' => [$a->id, $b->id]])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('teacher_subjects', ['academic_year_id' => $year->id, 'subject_id' => $b->id]);
        $student = Student::create(['name' => 'Siswa QA', 'grade' => 4, 'status' => 'active', 'gender' => 'P']);
        StudentAssessment::create(['academic_year_id' => $year->id, 'classroom_id' => $room->id,
            'assessment_component_id' => $component->id, 'student_id' => $student->id, 'input_by' => $teacher->user_id, 'semester' => 1, 'score' => 87]);
        $report = app(ReportCardService::class)->buildReportData($student, $room, $year, 1);
        $this->assertCount(1, $report);
        $this->assertEquals($a->id, $report[0]['subject']->id);
        $this->assertEquals(87, $report[0]['ki3_score']);
        $room->students()->attach($student, ['academic_year_id' => $year->id]);
        $secondStudent = Student::create(['name' => 'Siswa 4B', 'grade' => 4, 'status' => 'active', 'gender' => 'L']);
        $next->students()->attach($secondStudent, ['academic_year_id' => $year->id]);
        $kamad = User::factory()->create();
        $kamad->assignRole('kamad');
        $this->actingAs($kamad);
        $payload = ['year' => $year->id, 'semester' => 1, 'rooms' => [$room->id, $next->id]];
        $this->post(route('kamad.report-cards.generate-selected'), $payload)->assertSessionHasNoErrors();
        $this->post(route('kamad.report-cards.generate-selected'), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('report_cards', 2);
        $this->assertDatabaseHas('report_cards', ['student_id' => $student->id, 'classroom_id' => $room->id, 'status' => 'draft']);

    }
}
