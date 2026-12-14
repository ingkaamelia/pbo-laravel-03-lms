@extends('layouts.app')
@section('title', 'Form Kategori')
@section('content')
<div class="card"><div class="card-body">
    <h4>{{ $category->exists ? 'Edit' : 'Tambah' }} Kategori</h4>
    <form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
        @csrf @if($category->exists) @method('PUT') @endif
        <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name', $category->name) }}" required></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea></div>
        <button class="btn btn-brand">Simpan</button> <a href="{{ route('categories.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@endsection
