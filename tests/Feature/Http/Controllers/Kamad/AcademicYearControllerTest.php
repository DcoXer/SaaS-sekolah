<?php

namespace Tests\Feature\Http\Controllers\Kamad;

use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicYearControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $kamad;
    private User $operator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(\Illuminate\Support\Carbon::parse('2024-07-15 12:00'));

        $this->kamad = User::factory()->create();
        $this->kamad->assignRole('kamad');

        $this->operator = User::factory()->create();
        $this->operator->assignRole('operator');
    }

    public function test_kamad_can_view_academic_years(): void
    {
        $response = $this->actingAs($this->kamad)
                         ->get(route('kamad.academic-years.index'));

        $response->assertStatus(200);
    }

    public function test_operator_cannot_access_kamad_academic_years(): void
    {
        $response = $this->actingAs($this->operator)
                         ->get(route('kamad.academic-years.index'));

        $response->assertStatus(403);
    }

    public function test_kamad_can_approve_pending_academic_year(): void
    {
        $pending = AcademicYear::create([
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
            'status'     => 'pending',
        ]);

        $response = $this->actingAs($this->kamad)
                         ->patch(route('kamad.academic-years.approve', $pending));

        $response->assertRedirect();
        $this->assertNotNull($pending->fresh()->approved_at);
        $this->assertTrue($pending->fresh()->isPending());
    }

    public function test_kamad_cannot_approve_already_active_academic_year(): void
    {
        $active = AcademicYear::create([
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
            'status'     => 'active',
        ]);

        $response = $this->actingAs($this->kamad)
                         ->patch(route('kamad.academic-years.approve', $active));

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_activation_closes_previous_active_year(): void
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

        $this->actingAs($this->kamad)
             ->patch(route('kamad.academic-years.approve', $pending));

        $this->assertTrue($active->fresh()->isActive());
        $this->actingAs($this->kamad)->patch(route('kamad.academic-years.activate', $pending))
            ->assertSessionHasNoErrors();
        $this->assertEquals('closed', $active->fresh()->status);
        $this->assertEquals('active', $pending->fresh()->status);
    }

    public function test_operator_cannot_approve_academic_year(): void
    {
        $pending = AcademicYear::create([
            'name'       => '2024/2025',
            'start_date' => '2024-07-15',
            'end_date'   => '2025-06-30',
            'status'     => 'pending',
        ]);

        $response = $this->actingAs($this->operator)
                         ->patch(route('kamad.academic-years.approve', $pending));

        $response->assertStatus(403);
    }
    public function test_returned_proposal_requires_operator_resubmission(): void
    {
        $year = AcademicYear::create(['name' => '2024/25', 'start_date' => '2024-07-01', 'end_date' => '2025-06-30', 'status' => 'pending']);
        $this->actingAs($this->kamad)->patch(route('kamad.academic-years.return', $year), ['note' => 'Periksa tanggal mulai.'])->assertSessionHasNoErrors();
        $this->patch(route('kamad.academic-years.approve', $year))->assertSessionHasErrors('action');
        $this->assertSame('Periksa tanggal mulai.', $year->fresh()->revision_note);
        $this->actingAs($this->operator)->patch(route('operator.academic-years.update', $year), [
            'name' => $year->name, 'start_date' => '2024-07-15', 'end_date' => '2025-06-30',
        ])->assertSessionHasNoErrors();
        $this->assertNull($year->fresh()->revision_note);
        $this->actingAs($this->kamad)->patch(route('kamad.academic-years.approve', $year))->assertSessionHasNoErrors();
        $this->actingAs($this->operator)->delete(route('operator.academic-years.destroy', $year))->assertSessionHasErrors('action');
        $this->assertNotNull($year->fresh()->approved_at);
    }

    public function test_operator_can_cancel_only_unused_pending_year(): void
    {
        $unused = AcademicYear::create(['name' => 'A', 'start_date' => '2024-07-01', 'end_date' => '2025-06-30', 'status' => 'pending']);
        $used = AcademicYear::create(['name' => 'B', 'start_date' => '2025-07-01', 'end_date' => '2026-06-30', 'status' => 'pending']);
        $room = $used->classrooms()->create(['name' => '1A', 'grade' => 1]);
        $this->actingAs($this->operator)->delete(route('operator.academic-years.destroy', $used))->assertSessionHasErrors('action');
        $this->assertNotNull($room->fresh());
        $this->delete(route('operator.academic-years.destroy', $unused))->assertSessionHasNoErrors();
        $this->assertNull($unused->fresh());
    }
}
