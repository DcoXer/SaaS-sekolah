<?php

namespace Tests\Unit\Services;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\User;
use App\Services\AcademicYearService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicYearServiceTest extends TestCase
{
    use RefreshDatabase;

    private AcademicYearService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(AcademicYearService::class);
        $this->travelTo(\Illuminate\Support\Carbon::parse('2024-07-15 12:00'));
    }

    public function test_can_create_academic_year(): void
    {
        $data = [
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
        ];

        $academicYear = $this->service->create($data);

        $this->assertInstanceOf(AcademicYear::class, $academicYear);
        $this->assertDatabaseHas('academic_years', [
            'name'   => '2024/2025',
            'status' => 'pending',
        ]);
    }

    public function test_new_academic_year_status_is_pending(): void
    {
        $academicYear = $this->service->create([
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
        ]);

        $this->assertTrue($academicYear->isPending());
        $this->assertFalse($academicYear->isActive());
    }

    public function test_activation_sets_status_to_active(): void
    {
        $academicYear = AcademicYear::create([
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
            'status'     => 'pending',
        ]);

        $this->service->approve($academicYear);
        $this->service->activate($academicYear);

        $this->assertTrue($academicYear->fresh()->isActive());
    }

    public function test_activation_closes_previous_active_academic_year(): void
    {
        $active = AcademicYear::create([
            'name'       => '2023/2024',
            'start_date' => '2023-07-15',
            'end_date'   => '2024-06-30',
            'status'     => 'active',
        ]);

        $pending = AcademicYear::create([
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
            'status'     => 'pending',
        ]);

        $this->service->approve($pending);
        $this->service->activate($pending);

        $this->assertTrue($active->fresh()->isClosed());
        $this->assertTrue($pending->fresh()->isActive());
    }

    public function test_get_active_returns_active_academic_year(): void
    {
        AcademicYear::create([
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
            'status'     => 'active',
        ]);

        $active = $this->service->getActive();

        $this->assertNotNull($active);
        $this->assertTrue($active->isActive());
    }

    public function test_get_active_returns_null_when_no_active_year(): void
    {
        $active = $this->service->getActive();

        $this->assertNull($active);
    }

    public function test_close_sets_status_to_closed(): void
    {
        $academicYear = AcademicYear::create([
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
            'status'     => 'active',
        ]);

        $this->service->close($academicYear);

        $this->assertTrue($academicYear->fresh()->isClosed());
    }

    public function test_activation_promotes_students(): void
    {
        $classroom = $this->previousClassroom();
        // Buat siswa grade 1-6
        foreach (range(1, 6) as $grade) {
            $student = Student::create([
                'nis'    => "NIS00{$grade}",
                'name'   => "Siswa Grade {$grade}",
                'gender' => 'L',
                'grade'  => $grade,
                'status' => 'active',
            ]);
            $classroom->students()->attach($student, ['academic_year_id' => $classroom->academic_year_id]);
        }

        $this->travelTo(\Illuminate\Support\Carbon::parse('2025-07-15 12:00'));
        $pending = AcademicYear::create([
            'name'       => '2025/2026',
            'start_date' => '2025-07-15',
            'end_date'   => '2026-06-30',
            'status'     => 'pending',
        ]);

        $nextRoom = $pending->classrooms()->create(['name' => '2A', 'grade' => 2]);
        $firstGrader = Student::where('nis', 'NIS001')->firstOrFail();
        $nextRoom->students()->attach($firstGrader->id, ['academic_year_id' => $pending->id]);
        $other = Student::create(['nis' => 'LAIN', 'name' => 'Siswa lain', 'gender' => 'P', 'grade' => 2, 'status' => 'active']);
        $nextRoom->students()->attach($other->id, ['academic_year_id' => $pending->id]);

        $preview = $this->service->activationPreview($pending);
        $this->assertSame(6, $preview['promoted']);
        $this->assertSame(6, $preview['unplaced']);
        $this->service->approve($pending);
        $this->service->activate($pending);

        $this->assertSame([], $nextRoom->students()->pluck('students.id')->all());
        $this->assertEquals(3, $other->fresh()->grade);
        $this->assertEquals(6, $classroom->students()->count());
        // Grade 1-5 naik satu tingkat
        foreach (range(1, 5) as $originalGrade) {
            $this->assertDatabaseHas('students', [
                'nis'   => "NIS00{$originalGrade}",
                'grade' => $originalGrade + 1,
            ]);
        }

        // Grade 6 jadi alumni
        $grade6 = Student::where('nis', 'NIS006')->first();
        $this->assertEquals('alumni', $grade6->status);
    }

    public function test_activation_sets_alumni_expires_at_for_graduating_students(): void
    {
        $user = User::create([
            'name'     => 'Wali Murid',
            'email'    => 'wali@test.test',
            'password' => bcrypt('password'),
        ]);

        $classroom = $this->previousClassroom();
        $student = Student::create([
            'user_id' => $user->id,
            'nis'     => 'NIS006',
            'name'    => 'Siswa Lulus',
            'gender'  => 'L',
            'grade'   => 6,
            'status'  => 'active',
        ]);

        $classroom->students()->attach($student, ['academic_year_id' => $classroom->academic_year_id]);
        $this->travelTo(\Illuminate\Support\Carbon::parse('2025-07-15 12:00'));
        $pending = AcademicYear::create([
            'name'       => '2025/2026',
            'start_date' => '2025-07-15',
            'end_date'   => '2026-06-30',
            'status'     => 'pending',
        ]);

        $this->service->approve($pending);
        $this->service->activate($pending);

        $this->assertNotNull($user->fresh()->alumni_expires_at);
    }

    private function previousClassroom(): \App\Models\Classroom
    {
        $previous = AcademicYear::create(['name' => '2024/2025', 'start_date' => '2024-07-15', 'end_date' => '2025-06-30', 'status' => 'active']);
        return $previous->classrooms()->create(['name' => 'Rombel A', 'grade' => 1]);
    }

    public function test_future_activation_has_no_side_effects(): void
    {
        $previous = $this->previousClassroom()->academicYear;
        $next = $this->service->create(['name' => '2025/2026', 'start_date' => '2025-07-01', 'end_date' => '2026-06-30']);
        $this->service->approve($next);
        try {
            $this->service->activate($next);
            $this->fail('Aktivasi dini harus ditolak.');
        } catch (\Illuminate\Validation\ValidationException $exception) {
            $this->assertArrayHasKey('action', $exception->errors());
        }
        $this->assertTrue($previous->fresh()->isActive());
        $this->assertTrue($next->fresh()->isPending());
    }

    public function test_operator_can_link_a_legacy_period_and_start_a_separate_intake(): void
    {
        $settings = app(\App\Services\PpdbService::class);
        $details = ['title' => 'PPDB', 'registration_start' => '2024-01-01', 'registration_end' => '2024-04-01', 'quota' => 10];
        $legacy = \App\Models\PpdbSetting::create($details);
        $first = $this->service->create(['name' => '2024/2025', 'start_date' => '2024-07-15', 'end_date' => '2025-06-30']);
        $second = $this->service->create(['name' => '2025/2026', 'start_date' => '2025-07-01', 'end_date' => '2026-06-30']);

        $linked = $settings->upsertSetting($details + ['academic_year_id' => $first->id]);
        $next = $settings->upsertSetting($details + ['academic_year_id' => $second->id]);

        $this->assertSame($legacy->id, $linked->id);
        $this->assertNotEquals($linked->id, $next->id);
        $this->assertEquals($first->id, $legacy->fresh()->academic_year_id);
        $this->assertSame($next->id, $settings->getSetting()->id);
    }

    public function test_admission_fee_follows_admission_year_before_activation(): void
    {
        $this->previousClassroom();
        $future = $this->service->create(['name' => '2025/2026', 'start_date' => '2025-07-01', 'end_date' => '2026-06-30']);
        $setting = \App\Models\PpdbSetting::create([
            'academic_year_id' => $future->id, 'title' => 'PPDB', 'quota' => 10, 'uang_masuk_amount' => 45000,
            'registration_start' => '2025-01-01', 'registration_end' => '2025-06-01',
        ]);
        $applicant = $setting->registrations()->create([
            'registration_number' => 'TEST-FEE', 'full_name' => 'Calon', 'gender' => 'female', 'status' => 'pending',
            'birth_place' => 'Jakarta', 'birth_date' => '2018-01-01', 'address' => 'Jakarta',
            'parent_name' => 'Wali', 'parent_phone' => '0000000000',
        ]);
        app(\App\Services\PpdbService::class)->accept($applicant, User::factory()->create()->id);

        $this->assertDatabaseHas('invoices', [
            'ppdb_registration_id' => $applicant->id, 'student_id' => null, 'amount' => 45000,
            'academic_year_id' => $future->id,
        ]);
    }

    public function test_activation_only_converts_accepted_applicants_for_the_target_year(): void
    {
        $target = $this->service->create(['name' => '2024/2025', 'start_date' => '2024-07-15', 'end_date' => '2025-06-30']);
        $future = $this->service->create(['name' => '2025/2026', 'start_date' => '2025-07-01', 'end_date' => '2026-06-30']);
        foreach ([$target->id, $future->id, null] as $index => $yearId) {
            $setting = \App\Models\PpdbSetting::create(['academic_year_id' => $yearId, 'title' => 'PPDB', 'registration_start' => '2024-01-01', 'registration_end' => '2024-04-01', 'quota' => 10]);
            $registration = $setting->registrations()->make([
                'registration_number' => "TEST-$index", 'full_name' => "Siswa $index", 'gender' => 'male',
                'birth_place' => 'Jakarta', 'birth_date' => '2017-01-01', 'address' => 'Jakarta', 'parent_name' => 'Wali', 'parent_phone' => '081234567890',
            ]);
            $registration->status = 'accepted';
            $registration->save();
        }
        $this->service->approve($target);
        $this->assertSame([
            'previous' => null, 'promoted' => 0, 'graduated' => 0, 'incoming' => 1, 'unplaced' => 1,
        ], $this->service->activationPreview($target));
        $this->service->activate($target);
        $this->assertDatabaseCount('students', 1);
        $this->assertDatabaseHas('students', ['name' => 'Siswa 0', 'grade' => 1]);
        foreach (['TEST-1', 'TEST-2'] as $number) {
            $this->assertDatabaseHas('ppdb_registrations', ['registration_number' => $number, 'student_id' => null]);
        }
    }
}
