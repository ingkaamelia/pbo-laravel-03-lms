@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Kategori Kelas</h3><a href="{{ route('categories.create') }}" class="btn btn-brand">+ Kategori</a></div>
<div class="card"><div class="card-body p-0"><table class="table mb-0 align-middle">
    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah kelas</th><th></th></tr></thead>
    <tbody>
    @forelse ($categories as $c)
        <tr><td>{{ $c->name }}</td><td>{{ $c->description }}</td><td>{{ $c->courses_count }}</td>
        <td class="text-end">
            <a href="{{ route('categories.edit', $c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <form method="POST" action="{{ route('categories.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
        </td></tr>
    @empty
        <tr><td colspan="4" class="text-muted p-3">Belum ada kategori.</td></tr>
    @endforelse
    </tbody></table></div></div>
@endsection
