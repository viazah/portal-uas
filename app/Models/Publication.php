<?php

namespace App\Models;

use Database\Factories\PublicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Publication extends Model
{
    /** @use HasFactory<PublicationFactory> */
    use HasFactory;

    protected $fillable = ['researcher_id', 'title', 'slug', 'authors', 'type', 'abstract', 'published_year', 'venue', 'doi_url', 'is_published'];

    protected function casts(): array
    {
        return ['published_year' => 'integer', 'is_published' => 'boolean'];
    }

    public function researcher(): BelongsTo
    {
        return $this->belongsTo(Researcher::class);
    }
}
