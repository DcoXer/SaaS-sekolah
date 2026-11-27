<?php

namespace Tests\Feature;

use App\Models\SchoolPost;
use App\Models\SchoolHeroPhoto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicEditorialTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_public_hero_uses_its_current_cms_photos_in_order(): void
    {
        foreach (['tentang', 'galeri', 'ekskul'] as $slug) {
            $old = SchoolHeroPhoto::create(['page' => $slug, 'order' => 2, 'file_path' => "hero/{$slug}-0.jpg"]);
            $new = SchoolHeroPhoto::create(['page' => $slug, 'order' => 1, 'file_path' => "school/hero/{$slug}/upload.jpg"]);
            $this->get("/{$slug}")->assertInertia(fn (Assert $page) => $page
                ->where('heroPhotos', [
                    Storage::disk('public')->url($new->file_path),
                    Storage::disk('public')->url($old->file_path),
                ]));
            $new->delete();
            $this->get("/{$slug}")->assertInertia(fn (Assert $page) => $page
                ->where('heroPhotos', [Storage::disk('public')->url($old->file_path)]));
        }
    }

    public function test_related_posts_prioritize_category_and_exclude_current_and_unpublished(): void
    {
        foreach (['current', 'same', 'other', 'draft', 'older', 'oldest'] as $i => $slug) {
            SchoolPost::create([
                'title' => $slug, 'slug' => $slug, 'content' => '<p>Isi</p>',
                'category' => $slug === 'same' || $slug === 'current' ? 'berita' : 'pengumuman',
                'is_published' => $slug !== 'draft', 'published_at' => now()->subDays($i === 1 ? 20 : $i),
            ]);
        }
        $this->get('/berita/current')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('BeritaDetail')->has('related', 3)
            ->where('related.0.slug', 'same')->where('related.1.slug', 'other')->where('related.2.slug', 'older'));
        $this->get('/berita/draft')->assertNotFound();
    }

    public function test_empty_gallery_and_article_without_related_media(): void
    {
        $this->get('/galeri')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Galeri')->has('galleries', 0));
        SchoolPost::create(['title' => 'Info', 'slug' => 'info', 'content' => 'Tes', 'category' => 'pengumuman', 'is_published' => true]);
        $this->get('/berita/info')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('BeritaDetail')->has('related', 0)->where('post.cover_image', null));
    }
}
