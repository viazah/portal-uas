<?php

namespace App\Models;

use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory;

    protected $fillable = ['name', 'slug', 'degree', 'accreditation', 'description'];

    public function researchers(): HasMany
    {
        return $this->hasMany(Researcher::class);
    }
}
