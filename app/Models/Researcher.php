<?php

namespace App\Models;

use Database\Factories\ResearcherFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Researcher extends Model
{
    /** @use HasFactory<ResearcherFactory> */
    use HasFactory;

    protected $fillable = ['study_program_id', 'name', 'slug', 'nidn', 'position', 'email', 'photo', 'bio', 'research_interests'];

    protected function casts(): array
    {
        return ['research_interests' => 'array'];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function publications(): HasMany
    {
        return $this->hasMany(Publication::class);
    }
}
