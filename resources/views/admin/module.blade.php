@extends('layouts.admin')

@section('title', $title)
@section('heading', $title)

@section('content')
    <div class="rounded-lg border border-slate-200 bg-white p-6">
        <h2 class="font-display text-xl font-bold">{{ $title }}</h2>
        <p class="mt-2 text-slate-600">Modul khusus ini mengikuti hak akses yang ditetapkan dalam PRD.</p>
    </div>
@endsection
