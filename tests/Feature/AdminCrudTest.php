<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->admin);
    }

    public function test_admin_can_create_update_and_delete_program_with_unique_slug(): void
    {
        $this->post(route('admin.program-studi.store'), [
            'name' => 'Sains Data', 'degree' => 'Sarjana (S1)', 'accreditation' => 'Baik', 'description' => 'Program studi baru.',
        ])->assertRedirect(route('admin.program-studi.index'));

        $this->post(route('admin.program-studi.store'), [
            'name' => 'Sains Data', 'degree' => 'Sarjana (S1)', 'accreditation' => 'Baik', 'description' => 'Program studi kedua.',
        ])->assertRedirect(route('admin.program-studi.index'));

        $first = StudyProgram::where('slug', 'sains-data')->firstOrFail();
        $this->assertDatabaseHas('study_programs', ['slug' => 'sains-data-2']);

        $this->put(route('admin.program-studi.update', $first), [
            'name' => 'Sains Data Terapan', 'degree' => 'Sarjana (S1)', 'accreditation' => 'Unggul', 'description' => 'Diperbarui.',
        ])->assertRedirect(route('admin.program-studi.index'));
        $this->assertDatabaseHas('study_programs', ['id' => $first->id, 'slug' => 'sains-data-terapan']);

        $this->delete(route('admin.program-studi.destroy', $first))->assertRedirect(route('admin.program-studi.index'));
        $this->assertDatabaseMissing('study_programs', ['id' => $first->id]);
    }

    public function test_admin_list_search_is_paged_and_keeps_search_query(): void
    {
        Facility::factory()->count(13)->create(['name' => 'Laboratorium Kimia']);
        Facility::factory()->create(['name' => 'Perpustakaan']);

        $this->get(route('admin.fasilitas.index', ['q' => 'laboratorium']))
            ->assertOk()
            ->assertSee('Laboratorium Kimia')
            ->assertDontSee('Perpustakaan')
            ->assertSee('q=laboratorium');

        $this->get(route('admin.fasilitas.index'))
            ->assertOk()
            ->assertSee('page=2');
    }

    public function test_editor_can_manage_news_but_is_forbidden_from_admin_only_modules(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'editor']))
            ->get(route('admin.berita.index'))->assertOk();

        $this->get(route('admin.fasilitas.index'))->assertForbidden();

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.hero-slides.index'))->assertForbidden();
    }

    public function test_news_uses_unique_slugs_and_published_content_is_public(): void
    {
        foreach ([1, 2] as $iteration) {
            $this->post(route('admin.berita.store'), [
                'title' => 'Berita Sama',
                'category' => 'Akademik',
                'excerpt' => 'Ringkasan berita.',
                'body' => 'Isi berita yang dikelola admin.',
                'is_published' => 1,
            ])->assertRedirect(route('admin.berita.index'));
        }

        $this->assertDatabaseHas('posts', ['slug' => 'berita-sama', 'type' => 'news']);
        $this->assertDatabaseHas('posts', ['slug' => 'berita-sama-2', 'type' => 'news']);
        $this->get(route('news.show', 'berita-sama'))->assertOk()->assertSee('Isi berita yang dikelola admin.');
    }

    public function test_uploaded_hero_image_uses_the_configured_storage_disk(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $this->post(route('admin.hero-slides.store'), [
            'title' => 'Agenda Kampus',
            'subtitle' => 'Kegiatan terkini',
            'image' => UploadedFile::fake()->image('hero.jpg'),
            'link_url' => 'https://example.test/agenda',
            'sort_order' => 0,
            'is_active' => 1,
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::firstOrFail();
        $this->assertStringStartsWith('portal/hero-slider/', $slide->image);
        Storage::disk('public')->assertExists($slide->image);
    }

    public function test_admin_user_password_is_hashed_and_optional_on_edit(): void
    {
        $this->post(route('admin.users.store'), [
            'name' => 'Editor Baru', 'email' => 'editor-new@example.test', 'role' => 'editor', 'password' => 'secure-password',
        ])->assertRedirect(route('admin.users.index'));

        $managedUser = User::where('email', 'editor-new@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('secure-password', $managedUser->password));

        $this->put(route('admin.users.update', $managedUser), [
            'name' => 'Editor Diperbarui', 'email' => 'editor-new@example.test', 'role' => 'editor', 'password' => '',
        ])->assertRedirect(route('admin.users.index'));
        $managedUser->refresh();
        $this->assertTrue(Hash::check('secure-password', $managedUser->password));
    }

    public function test_database_content_is_rendered_on_public_pages(): void
    {
        $this->post(route('admin.sambutan.store'), [
            'title' => 'Pesan Pimpinan Terkini', 'content' => 'Konten sambutan dari basis data.', 'is_published' => 1,
        ])->assertRedirect(route('admin.sambutan.index'));

        $this->get(route('home'))->assertOk()->assertSee('Pesan Pimpinan Terkini')->assertSee('Konten sambutan dari basis data.');
    }
}
