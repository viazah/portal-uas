<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicationSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Validasi ketat mencegah parameter pencarian dan filter yang tidak sesuai skema. */
    public function rules(): array
    {
        return [
            'q' => ['sometimes', 'nullable', 'string', 'max:255'],
            'year' => ['sometimes', 'nullable', 'integer', 'min:1900', 'max:2100', Rule::exists('publications', 'published_year')],
            'type' => ['sometimes', 'nullable', Rule::in(['jurnal', 'prosiding', 'buku', 'lainnya'])],
            'program' => ['sometimes', 'nullable', 'integer', Rule::exists('study_programs', 'id')],
        ];
    }
}
