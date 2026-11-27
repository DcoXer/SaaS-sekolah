<?php

namespace Tests\Feature;

use App\Models\SchoolSetting;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicAboutTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_uses_profile_photos_and_public_fields(): void
    {
        SchoolSetting::create(['name' => 'Sekolah', 'principal_name' => 'Kepala QA', 'address' => 'Jalan Sekolah', 'website' => 'https://school-management.test', 'stamp' => 'internal.png']);
        User::factory()->create(['name' => 'Kepala QA', 'avatar' => 'avatars/head.jpg'])->assignRole('kamad');
        $user = User::factory()->create(['avatar' => 'avatars/teacher.jpg']);
        Teacher::create(['user_id' => $user->id, 'type' => 'guru_kelas', 'gender' => 'P', 'nip' => '12345', 'position' => 'wakamad_kesiswaan']);

        $this->get('/tentang')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Tentang')->where('stats.teachers', 1)->where('stats.students', 0)
            ->where('footerDetails.website', null)->where('footerDetails.address', 'Jalan Sekolah')
            ->where('school.website', null)->missing('school.stamp')->missing('school.principal_nip')
            ->where('school.principal_photo', fn ($url) => str_ends_with($url, '/avatars/head.jpg'))
            ->where('structure.guru_kelas.0.photo', fn ($url) => str_ends_with($url, '/avatars/teacher.jpg'))
            ->where('structure.wakamad.0.position', 'wakamad_kesiswaan')
            ->missing('structure.guru_kelas.0.nip')->missing('structure.wakamad.0.id'));
    }

    public function test_empty_profile_remains_accessible(): void
    {
        $this->get('/tentang')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Tentang')->where('school', null)->where('footerDetails', null)->where('stats.teachers', 0)
            ->has('structure.guru_kelas', 0)->has('heroPhotos', 0));
    }
}
