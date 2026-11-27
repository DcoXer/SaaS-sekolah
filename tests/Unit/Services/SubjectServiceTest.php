<?php

namespace Tests\Unit\Services;

use App\Models\Subject;
use App\Services\SubjectService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectServiceTest extends TestCase
{
    use RefreshDatabase;

    private SubjectService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new SubjectService();
    }

    public function test_can_create_subject(): void
    {
        $subject = $this->service->create([
            'name'  => 'Matematika',
        ]);

        $this->assertInstanceOf(Subject::class, $subject);
        $this->assertDatabaseHas('subjects', [
            'name'  => 'Matematika',
        ]);
    }

    public function test_can_update_subject(): void
    {
        $subject = Subject::create(['name' => 'Matematika']);

        $updated = $this->service->update($subject, [
            'name'  => 'Matematika Updated',
        ]);

        $this->assertEquals('Matematika Updated', $updated->name);
    }

    public function test_can_delete_subject(): void
    {
        $subject = Subject::create(['name' => 'Matematika']);

        $this->service->delete($subject);

        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }

    public function test_catalog_orders_subjects_by_name(): void
    {
        Subject::create(['name' => 'Matematika']);
        Subject::create(['name' => 'IPA']);
        Subject::create(['name' => 'Bahasa Indonesia']);

        $this->assertSame(['Bahasa Indonesia', 'IPA', 'Matematika'], $this->service->getAll()->pluck('name')->all());
    }
}
