<?php

namespace Database\Factories;

use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Researcher> */
class ResearcherFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'study_program_id' => StudyProgram::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99999),
            'nidn' => fake()->unique()->numerify('##########'),
            'position' => fake()->randomElement(['Lektor', 'Lektor Kepala', 'Asisten Ahli']),
            'email' => fake()->unique()->safeEmail(),
            'photo' => null,
            'bio' => fake()->paragraph(),
            'research_interests' => fake()->words(3),
        ];
    }
}
