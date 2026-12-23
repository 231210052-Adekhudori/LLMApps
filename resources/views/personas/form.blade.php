@extends('layouts.llm')
@section('title', $persona->exists ? 'Edit Persona' : 'Tambah Persona')
@section('content')
@if ($errors->any())
    <div class="alert alert-danger">{!! implode('<br>', array_map('e', $errors->all())) !!}</div>
@endif
<form method="POST" action="{{ $persona->exists ? route('personas.update', $persona) : route('personas.store') }}" class="card card-body">
    @csrf
    @if ($persona->exists) @method('PUT') @endif

    <label>Nama</label>
    <input name="name" class="form-control mb-2" value="{{ old('name', $persona->name) }}">
    <label>Deskripsi</label>
    <input name="description" class="form-control mb-2" value="{{ old('description', $persona->description) }}">
    <label>System Prompt</label>
    <textarea name="system_prompt" rows="6" class="form-control mb-2">{{ old('system_prompt', $persona->system_prompt) }}</textarea>
    <label>Model (boleh kosong)</label>
    <input name="default_model" class="form-control mb-2" value="{{ old('default_model', $persona->default_model) }}">
    <label>Temperature (0-2)</label>
    <input type="number" step="0.1" name="temperature" class="form-control mb-2" value="{{ old('temperature', $persona->temperature ?? 0.7) }}">
    <label>Top P (0-1)</label>
    <input type="number" step="0.1" name="top_p" class="form-control mb-2" value="{{ old('top_p', $persona->top_p ?? 0.9) }}">
    <label>Num Ctx</label>
    <input type="number" name="num_ctx" class="form-control mb-2" value="{{ old('num_ctx', $persona->num_ctx ?? 4096) }}">
    <label>Max Tokens (boleh kosong)</label>
    <input type="number" name="max_tokens" class="form-control mb-2" value="{{ old('max_tokens', $persona->max_tokens) }}">

    <input type="hidden" name="is_default" value="0">
    <label><input type="checkbox" name="is_default" value="1" @checked(old('is_default', $persona->is_default))> Jadikan default</label>

    <button class="btn btn-success">Simpan</button>
</form>
@endsection
