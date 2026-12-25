<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicationResearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_publication_search_matches_title_abstract_authors_and_related_researcher_case_insensitively(): void
    {
        $researcher = Researcher::factory()->create(['name' => 'Regular Researcher']);
        Publication::factory()->for($researcher)->create([
            'title' => 'Title QZX Match', 'abstract' => 'Plain abstract.', 'authors' => 'Author One',
        ]);
        Publication::factory()->for($researcher)->create([
            'title' => 'Abstract result', 'abstract' => 'Abstract QZX Match.', 'authors' => 'Author Two',
        ]);
        Publication::factory()->for($researcher)->create([
            'title' => 'Authors result', 'abstract' => 'Plain abstract.', 'authors' => 'Author QZX Match',
        ]);
        $namedResearcher = Researcher::factory()->create(['name' => 'Researcher QZX Name']);
        Publication::factory()->for($namedResearcher)->create([
            'title' => 'Researcher result', 'abstract' => 'Plain abstract.', 'authors' => 'Author Three',
        ]);
        Publication::factory()->for($researcher)->create([
            'title' => 'Unpublished QZX title', 'is_published' => false,
        ]);

        foreach ([
            'title QZX' => 'Title QZX Match',
            'ABSTRACT qzx' => 'Abstract result',
            'author qzx' => 'Authors result',
            'researcher qzx' => 'Researcher result',
        ] as $term => $expectedTitle) {
            $this->get(route('publications.index', ['q' => $term]))
                ->assertOk()
                ->assertSee($expectedTitle)
                ->assertDontSee('Unpublished QZX title');
        }

        $this->get(route('publications.index', ['q' => 'researcher qzx']))
            ->assertDontSee('Title QZX Match');
    }

    public function test_publication_year_filter_returns_only_published_records_from_that_year(): void
    {
        $researcher = Researcher::factory()->create();
        Publication::factory()->for($researcher)->create(['title' => 'Year 2024 record', 'published_year' => 2024]);
        Publication::factory()->for($researcher)->create(['title' => 'Year 2025 record', 'published_year' => 2025]);
        $hidden = Publication::factory()->for($researcher)->create(['title' => 'Hidden 2024 record', 'published_year' => 2024, 'is_published' => false]);

        $this->get(route('publications.index', ['year' => 2024]))
            ->assertOk()
            ->assertSee('Year 2024 record')
            ->assertDontSee('Year 2025 record')
            ->assertDontSee('Hidden 2024 record');

        $this->get(route('publications.show', $hidden->slug))->assertNotFound();
        $this->get(route('researchers.show', $researcher->slug))->assertDontSee('Hidden 2024 record');
    }

    public function test_search_year_type_and_program_filters_can_be_combined_and_remain_in_pagination(): void
    {
        $program = StudyProgram::factory()->create();
        $researcher = Researcher::factory()->for($program)->create(['name' => 'Combined Researcher']);
        foreach (range(1, 10) as $number) {
            Publication::factory()->for($researcher)->create([
                'title' => 'Combined result '.$number,
                'authors' => 'Combined Authors',
                'type' => 'jurnal',
                'published_year' => 2026,
            ]);
        }

        $otherProgram = StudyProgram::factory()->create();
        $otherResearcher = Researcher::factory()->for($otherProgram)->create();
        Publication::factory()->for($otherResearcher)->create([
            'title' => 'Combined wrong program', 'authors' => 'Combined Authors', 'type' => 'jurnal', 'published_year' => 2026,
        ]);
        Publication::factory()->for($researcher)->create([
            'title' => 'Combined wrong type', 'authors' => 'Combined Authors', 'type' => 'buku', 'published_year' => 2026,
        ]);

        $filters = ['q' => 'combined', 'year' => 2026, 'type' => 'jurnal', 'program' => $program->id];
        $response = $this->get(route('publications.index', $filters));
        $response->assertOk()
            ->assertSee('Combined result 1')
            ->assertDontSee('Combined wrong program')
            ->assertDontSee('Combined wrong type')
            ->assertSee('page=2')
            ->assertSee('program='.$program->id);
        $response->assertViewHas('publications', fn ($paginator) => $paginator->total() === 10 && $paginator->perPage() === 9);

        $secondPage = $this->get(route('publications.index', $filters + ['page' => 2]));
        $secondPage->assertOk()->assertSee('year=2026')->assertSee('program='.$program->id);
        $secondPage->assertViewHas('publications', fn ($paginator) => $paginator->currentPage() === 2 && $paginator->total() === 10);
    }

    public function test_editor_is_forbidden_from_researcher_management_and_can_create_publication_with_unique_slug(): void
    {
        $program = StudyProgram::factory()->create();
        $researcher = Researcher::factory()->for($program)->create();
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get(route('admin.peneliti.index'))->assertForbidden();

        $payload = [
            'researcher_id' => $researcher->id,
            'title' => 'Publikasi Judul Sama',
            'authors' => 'Nama Penulis',
            'type' => 'jurnal',
            'abstract' => 'Abstrak publikasi.',
            'published_year' => 2026,
            'venue' => 'Jurnal Teknologi',
            'doi_url' => 'https://doi.org/10.1000/sample',
            'is_published' => 1,
        ];

        $this->post(route('admin.publikasi.store'), $payload)->assertRedirect(route('admin.publikasi.index'));
        $this->post(route('admin.publikasi.store'), $payload)->assertRedirect(route('admin.publikasi.index'));

        $this->assertDatabaseHas('publications', ['slug' => 'publikasi-judul-sama', 'researcher_id' => $researcher->id]);
        $this->assertDatabaseHas('publications', ['slug' => 'publikasi-judul-sama-2', 'researcher_id' => $researcher->id]);
    }

    public function test_admin_can_create_researcher_with_storage_photo_and_slug(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);
        $admin = User::factory()->create(['role' => 'admin']);
        $program = StudyProgram::factory()->create();

        $this->actingAs($admin)->post(route('admin.peneliti.store'), [
            'study_program_id' => $program->id,
            'name' => 'Dr. Riset Baru',
            'nidn' => '1234567890',
            'position' => 'Lektor',
            'email' => 'riset@example.test',
            'photo' => UploadedFile::fake()->image('researcher.jpg'),
            'bio' => 'Biografi singkat.',
            'research_interests' => "AI\nData Science",
        ])->assertRedirect(route('admin.peneliti.index'));

        $researcher = Researcher::where('slug', 'dr-riset-baru')->firstOrFail();
        $this->assertSame(['AI', 'Data Science'], $researcher->research_interests);
        $this->assertStringStartsWith('portal/peneliti/', $researcher->photo);
        Storage::disk('public')->assertExists($researcher->photo);
    }

    public function test_home_displays_the_three_newest_published_publications(): void
    {
        $researcher = Researcher::factory()->create();
        foreach ([2022, 2024, 2025, 2026] as $year) {
            Publication::factory()->for($researcher)->create(['published_year' => $year, 'title' => 'Published '.$year]);
        }
        Publication::factory()->for($researcher)->create([
            'published_year' => 2027, 'title' => 'Unpublished future item', 'is_published' => false,
        ]);

        $this->get(route('home'))->assertOk()->assertViewHas('publications', function ($publications): bool {
            return $publications->count() === 3 && $publications->pluck('year')->all() === [2026, 2025, 2024];
        })->assertDontSee('Unpublished future item');
    }

    public function test_publication_search_and_filter_parameters_are_validated(): void
    {
        $this->get(route('publications.index', ['year' => 'not-a-year']))->assertSessionHasErrors('year');
        $this->get(route('publications.index', ['type' => 'thesis']))->assertSessionHasErrors('type');
        $this->get(route('publications.index', ['program' => 999999]))->assertSessionHasErrors('program');
        $this->get(route('publications.index', ['q' => str_repeat('x', 256)]))->assertSessionHasErrors('q');
    }
}
