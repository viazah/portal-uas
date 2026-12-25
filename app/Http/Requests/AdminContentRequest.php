<?php

namespace App\Http\Requests;

use App\Models\Researcher;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() instanceof User;
    }

    /** Aturan validasi diambil dari definisi field tiap modul admin. */
    public function rules(): array
    {
        $module = config('admin.modules.'.$this->route('module'));
        abort_unless($module, 404);

        $recordId = $this->route('record');
        $rules = [];

        foreach ($module['fields'] as $name => $field) {
            $rule = $field['rules'];

            if ($name === 'password' && $recordId) {
                $rule = 'nullable|string|min:8';
            }

            if ($name === 'image' && $recordId) {
                $rule = 'nullable|image|max:5120';
            }

            if (($module['model'] ?? null) === User::class && $name === 'email' && $recordId) {
                $rule = ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($recordId)];
            }

            if (($module['model'] ?? null) === Researcher::class && $name === 'nidn' && $recordId) {
                $rule = ['nullable', 'string', 'max:20', Rule::unique('researchers', 'nidn')->ignore($recordId)];
            }

            $rules[$name] = $rule;
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $module = config('admin.modules.'.$this->route('module'));
        if (! $module) {
            return;
        }

        $checkboxes = [];
        foreach ($module['fields'] as $name => $field) {
            if ($field['type'] === 'checkbox') {
                $checkboxes[$name] = $this->boolean($name);
            }
        }

        $this->merge($checkboxes);
    }
}
