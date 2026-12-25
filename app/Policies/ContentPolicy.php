<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ContentPolicy
{
    /** Policy membatasi editor pada berita dan pengumuman saja. */
    public function before(User $user, string $ability, mixed $resource = null): ?bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        $model = is_string($resource) ? $resource : ($resource instanceof Model ? $resource::class : null);

        return $user->role === 'editor' && in_array($model, [Post::class, Publication::class], true);
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Model $record): bool
    {
        return true;
    }

    public function update(User $user, Model $record): bool
    {
        return true;
    }

    public function delete(User $user, Model $record): bool
    {
        return true;
    }
}
