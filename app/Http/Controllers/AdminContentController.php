<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminContentRequest;
use App\Models\Post;
use App\Models\Researcher;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminContentController extends Controller
{
    public function index(Request $request): View
    {
        $module = $this->module($request);
        $class = $module['model'];
        $this->authorize('viewAny', $class);

        $query = $this->query($module);
        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            // Pencarian lintas kolom memakai whereLike agar portabel dan tidak peka kapitalisasi.
            $query->where(function (Builder $builder) use ($module, $search): void {
                foreach ($module['searchable'] as $index => $column) {
                    $index === 0
                        ? $builder->whereLike($column, '%'.$search.'%')
                        : $builder->orWhereLike($column, '%'.$search.'%');
                }
            });
        }

        $records = $query->latest('id')->paginate(12)->withQueryString();

        return view('admin.index', compact('module', 'records', 'search'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $module = $this->module($request);
        $this->authorize('create', $module['model']);
        if (isset($module['fixed_slug']) && ($existing = $this->query($module)->first())) {
            return redirect()->route($module['route'].'.edit', $existing->getKey());
        }

        return view('admin.form', ['module' => $module, 'record' => null, 'formOptions' => $this->formOptions($module)]);
    }

    public function store(AdminContentRequest $request): RedirectResponse
    {
        $module = $this->module($request);
        $class = $module['model'];
        $this->authorize('create', $class);
        if (isset($module['fixed_slug']) && $this->query($module)->exists()) {
            return redirect()->route($module['route'].'.index')->withErrors(['title' => 'Konten tunggal ini sudah dibuat. Silakan ubah data yang tersedia.']);
        }

        $data = $this->validatedData($request, $module);
        $record = new $class;
        if ($class === Post::class) {
            $data['user_id'] = $request->user()->id;
            $data['type'] = $module['fixed_type'];
            $data['published_at'] = ($data['is_published'] ?? false) ? now() : null;
        }
        if (isset($module['fixed_slug'])) {
            $data['slug'] = $module['fixed_slug'];
        } elseif (isset($module['slug_from'])) {
            $data['slug'] = $this->uniqueSlug($class, $data[$module['slug_from']]);
        }

        $record->fill($data)->save();

        return redirect()->route($module['route'].'.index')->with('status', $module['title'].' berhasil ditambahkan.');
    }

    public function edit(Request $request): View
    {
        $module = $this->module($request);
        $record = $this->findRecord($request, $module);
        $this->authorize('update', $record);

        return view('admin.form', ['module' => $module, 'record' => $record, 'formOptions' => $this->formOptions($module)]);
    }

    public function update(AdminContentRequest $request): RedirectResponse
    {
        $module = $this->module($request);
        $record = $this->findRecord($request, $module);
        $this->authorize('update', $record);
        $data = $this->validatedData($request, $module);

        if ($record instanceof Post) {
            $data['type'] = $module['fixed_type'];
            if (array_key_exists('is_published', $data)) {
                $data['published_at'] = $data['is_published'] ? ($record->published_at ?? now()) : null;
            }
        }
        if (isset($module['fixed_slug'])) {
            $data['slug'] = $module['fixed_slug'];
        } elseif (isset($module['slug_from'])) {
            $data['slug'] = $this->uniqueSlug($module['model'], $data[$module['slug_from']], $record->getKey());
        }

        $record->fill($data)->save();

        return redirect()->route($module['route'].'.index')->with('status', $module['title'].' berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $module = $this->module($request);
        $record = $this->findRecord($request, $module);
        $this->authorize('delete', $record);
        $this->deleteStoredImage($record, $module);
        $record->delete();

        return redirect()->route($module['route'].'.index')->with('status', $module['title'].' berhasil dihapus.');
    }

    private function module(Request $request): array
    {
        $module = config('admin.modules.'.$request->route('module'));
        abort_unless($module, 404);
        $module['route'] = $request->route('route_name');

        return $module;
    }

    private function query(array $module): Builder
    {
        $query = $module['model']::query();
        if (isset($module['with'])) {
            $query->with($module['with']);
        }
        if (isset($module['scope_slug'])) {
            $query->where('slug', $module['scope_slug']);
        }
        if (isset($module['scope_type'])) {
            $query->where('type', $module['scope_type']);
        }

        return $query;
    }

    private function findRecord(Request $request, array $module): mixed
    {
        return $this->query($module)->findOrFail($request->route('record'));
    }

    private function formOptions(array $module): array
    {
        $options = [];
        foreach ($module['fields'] as $name => $field) {
            $options[$name] = match ($field['options_source'] ?? null) {
                'study_programs' => StudyProgram::query()->orderBy('name')->pluck('name', 'id')->all(),
                'researchers' => Researcher::query()->orderBy('name')->pluck('name', 'id')->all(),
                default => $field['options'] ?? [],
            };
        }

        return $options;
    }

    private function validatedData(AdminContentRequest $request, array $module): array
    {
        $data = $request->validated();
        if (($module['model'] ?? null) === Researcher::class && array_key_exists('research_interests', $data)) {
            // Bidang riset dari form baris-per-baris disimpan sebagai array JSON.
            $data['research_interests'] = array_values(array_filter(array_map('trim', preg_split('/\\R/', $data['research_interests'] ?? '') ?: [])));
        }
        $imageField = $module['image'] ?? null;

        if ($imageField && $request->hasFile($imageField)) {
            $disk = config('filesystems.default');
            $oldPath = $request->route('record') ? $this->findRecord($request, $module)->getAttribute($imageField) : null;
            $data[$imageField] = $request->file($imageField)->store('portal/'.$request->route('module'), $disk);
            if ($oldPath) {
                Storage::disk($disk)->delete($oldPath);
            }
        } else {
            unset($data[$imageField ?? '']);
        }

        if (($module['model'] ?? null) === User::class && blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        return $data;
    }

    private function deleteStoredImage(mixed $record, array $module): void
    {
        $field = $module['image'] ?? null;
        $path = $field ? $record->getAttribute($field) : null;
        if ($path) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }

    private function uniqueSlug(string $model, string $value, int|string|null $ignore = null): string
    {
        $base = Str::slug($value) ?: 'konten';
        $slug = $base;
        $suffix = 2;

        while ($model::query()->where('slug', $slug)->when($ignore, fn (Builder $query) => $query->whereKeyNot($ignore))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
