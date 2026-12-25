@extends('layouts.admin')

@section('title', ($record ? 'Ubah ' : 'Tambah ').$module['title'])
@section('heading', $module['title'])

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route($module['route'].'.index') }}" class="text-sm font-semibold text-blue-900 hover:underline">← Kembali ke daftar</a>
        <div class="mt-4 rounded-lg border border-slate-200 bg-white p-5 sm:p-8">
            <h2 class="font-display text-2xl font-bold">{{ $record ? 'Ubah' : 'Tambah' }} {{ $module['title'] }}</h2>
            <form method="POST" action="{{ $record ? route($module['route'].'.update', $record->getKey()) : route($module['route'].'.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                @if ($record) @method('PUT') @endif
                @foreach ($module['fields'] as $name => $field)
                    @php
                        $value = old($name, $record?->getAttribute($name));
                        $value = is_array($value) ? implode("\n", $value) : $value;
                        $inputId = 'field-'.$name;
                    @endphp
                    <div>
                        @if ($field['type'] === 'checkbox')
                            <label for="{{ $inputId }}" class="flex items-center gap-3 text-sm font-medium text-slate-800">
                                <input id="{{ $inputId }}" name="{{ $name }}" type="checkbox" value="1" @checked((bool) old($name, $record?->getAttribute($name) ?? false)) class="rounded border-slate-300 text-blue-900 focus:ring-blue-900">
                                {{ $field['label'] }}
                            </label>
                        @else
                            <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-semibold text-slate-800">{{ $field['label'] }}@if(str_contains($field['rules'], 'required')) <span class="text-red-600">*</span>@endif</label>
                            @if ($field['type'] === 'textarea')
                                <textarea id="{{ $inputId }}" name="{{ $name }}" rows="6" class="w-full rounded border-slate-300 text-sm focus:border-blue-900 focus:ring-blue-900" @required(str_contains($field['rules'], 'required'))>{{ $value }}</textarea>
                            @elseif ($field['type'] === 'select')
                                <select id="{{ $inputId }}" name="{{ $name }}" class="w-full rounded border-slate-300 text-sm focus:border-blue-900 focus:ring-blue-900" @required(str_contains($field['rules'], 'required'))>
                                    <option value="" @selected(blank($value))>-- Pilih opsi --</option>
                                    @foreach ($formOptions[$name] ?? [] as $option => $label)<option value="{{ $option }}" @selected((string) $value === (string) $option)>{{ $label }}</option>@endforeach
                                </select>
                            @elseif ($field['type'] === 'image')
                                <input id="{{ $inputId }}" name="{{ $name }}" type="file" accept="image/*" class="block w-full rounded border border-slate-300 p-2 text-sm" @required(! $record && str_contains($field['rules'], 'required'))>
                                @if ($record?->{$name})<p class="mt-2 text-xs text-slate-500">Gambar saat ini: {{ $record->{$name} }}</p>@endif
                                <p class="mt-1 text-xs text-slate-500">Format gambar, maksimal 5 MB.</p>
                            @else
                                <input id="{{ $inputId }}" name="{{ $name }}" type="{{ $field['type'] }}" value="{{ $field['type'] === 'password' ? '' : $value }}" class="w-full rounded border-slate-300 text-sm focus:border-blue-900 focus:ring-blue-900" @required(! ($record && $name === 'password') && str_contains($field['rules'], 'required')) @if($field['type'] === 'password') autocomplete="new-password" @endif>
                                @if ($name === 'password' && $record)<p class="mt-1 text-xs text-slate-500">Kosongkan jika tidak ingin mengganti kata sandi.</p>@endif
                            @endif
                        @endif
                        @error($name)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route($module['route'].'.index') }}" class="rounded border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold hover:bg-slate-50">Batal</a>
                    <button class="rounded bg-[#0F294A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-950">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
