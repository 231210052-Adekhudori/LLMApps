@extends('layouts.llm')
@section('title', 'Persona AI')
@section('content')
<a href="{{ route('personas.create') }}" class="btn btn-primary mb-3">Tambah Persona</a>
<div class="card"><div class="card-body table-responsive p-0">
<table class="table table-hover">
    <tr><th>Nama</th><th>Deskripsi</th><th>Temperature</th><th>Aksi</th></tr>
    @forelse ($personas as $p)
    <tr>
        <td>{{ $p->name }}</td>
        <td>{{ $p->description }}</td>
        <td>{{ $p->temperature }}</td>
        <td>
            <a href="{{ route('personas.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('personas.destroy', $p) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Hapus persona ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="4">Belum ada persona.</td></tr>
    @endforelse
</table>
</div></div>
@endsection
