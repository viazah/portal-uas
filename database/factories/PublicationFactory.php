<?php

namespace Database\Factories;

use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Publication> */
class PublicationFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(8);

        return [
            'researcher_id' => Researcher::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'authors' => fake()->name(),
            'type' => fake()->randomElement(['jurnal', 'prosiding', 'buku', 'lainnya']),
            'abstract' => fake()->paragraphs(2, true),
            'published_year' => fake()->numberBetween(2021, 2026),
            'venue' => fake()->company().' Research Journal',
            'doi_url' => 'https://doi.org/'.fake()->numerify('10.####/########'),
            'is_published' => true,
        ];
    }
}
