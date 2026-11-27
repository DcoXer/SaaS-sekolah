<?php

namespace Tests\Feature;

use App\Models\Extracurricular;
use App\Models\SchoolHeroPhoto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicActivityDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_directory_preserves_order_and_uses_active_activity_photos(): void
    {
        SchoolHeroPhoto::create(['page' => 'ekskul', 'order' => 1, 'file_path' => 'hero/ekskul-0.jpg']);
        $hidden = Extracurricular::create(['name' => 'Tersembunyi', 'is_active' => false]);
        $hidden->photos()->create(['path' => 'hidden.jpg']);
        $second = Extracurricular::create(['name' => 'Musik', 'sort_order' => 2, 'image' => 'cover.jpg']);
        $first = Extracurricular::create(['name' => 'Teater', 'sort_order' => 1]);
        $first->photos()->create(['path' => 'later.jpg', 'sort_order' => 3]);
        $first->photos()->create(['path' => 'first.jpg', 'sort_order' => 1]);

        $this->get('/ekskul')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Ekskul')->has('extracurriculars', 2)
            ->where('extracurriculars.0.id', $first->id)->where('extracurriculars.1.id', $second->id)
            ->where('extracurriculars.0.image', Storage::disk('public')->url('first.jpg'))
            ->where('extracurriculars.1.image', Storage::disk('public')->url('cover.jpg'))
            ->where('heroPhotos.0', Storage::disk('public')->url('hero/ekskul-0.jpg')));

        SchoolHeroPhoto::create(['page' => 'ekskul', 'order' => 2, 'file_path' => 'hero/upload.jpg']);
        SchoolHeroPhoto::create(['page' => 'ekskul', 'order' => 3, 'file_path' => 'hero/second.jpg']);
        $this->get('/ekskul')->assertInertia(fn (Assert $page) => $page
            ->has('heroPhotos', 3)->where('heroPhotos.1', Storage::disk('public')->url('hero/upload.jpg'))
            ->where('heroPhotos.2', Storage::disk('public')->url('hero/second.jpg')));
    }

    public function test_empty_directory_has_no_hero_photo(): void
    {
        $this->get('/ekskul')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Ekskul')->has('extracurriculars', 0)->has('heroPhotos', 0));
    }
}
