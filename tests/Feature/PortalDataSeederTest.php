<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\Researcher;
use App\Models\User;
use Database\Seeders\SamplePortalDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PortalDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_portal_samples_and_environment_accounts(): void
    {
        config([
            'portal.admin_email' => 'admin@example.test',
            'portal.admin_password' => 'admin-test-password',
            'portal.editor_email' => 'editor@example.test',
            'portal.editor_password' => 'editor-test-password',
        ]);

        $this->seed();

        $this->assertDatabaseCount('study_programs', 4);
        $this->assertDatabaseCount('researchers', 6);
        $this->assertDatabaseCount('publications', 20);
        $this->assertDatabaseCount('posts', 3);
        $this->assertDatabaseCount('pages', 2);

        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $editor = User::where('email', 'editor@example.test')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertSame('editor', $editor->role);
        $this->assertTrue(Hash::check('admin-test-password', $admin->password));
        $this->assertTrue(Hash::check('editor-test-password', $editor->password));

        $publication = Publication::with('researcher.studyProgram')->firstOrFail();
        $this->assertNotNull($publication->researcher);
        $this->assertNotNull($publication->researcher->studyProgram);
        $this->assertSame(2021, Publication::min('published_year'));
        $this->assertSame(2026, Publication::max('published_year'));
        $this->assertEqualsCanonicalizing(
            ['jurnal', 'prosiding', 'buku', 'lainnya'],
            Publication::query()->distinct()->pluck('type')->all(),
        );
        $this->assertSame(4, Researcher::query()->distinct('study_program_id')->count('study_program_id'));

        $this->seed(SamplePortalDataSeeder::class);
        $this->assertDatabaseCount('researchers', 6);
        $this->assertDatabaseCount('publications', 20);
    }

    public function test_publication_year_and_researcher_indexes_exist(): void
    {
        $indexes = Schema::getIndexes('publications');
        $indexedColumns = array_map(fn (array $index): array => $index['columns'], $indexes);

        $this->assertContains(['published_year'], $indexedColumns);
        $this->assertContains(['researcher_id'], $indexedColumns);
        $this->assertContains(['slug'], $indexedColumns);
    }
}
