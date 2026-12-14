@extends('layouts.app')
@section('title', 'Form Kelas')
@section('content')
<div class="card"><div class="card-body">
    <h4>{{ $course->exists ? 'Edit' : 'Buat' }} Kelas</h4>
    <form method="POST" action="{{ $course->exists ? route('courses.update', $course) : route('courses.store') }}">
        @csrf @if($course->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-3 mb-3"><label class="form-label">Kode</label><input name="code" class="form-control" value="{{ old('code', $course->code) }}" required></div>
            <div class="col-md-5 mb-3"><label class="form-label">Judul</label><input name="title" class="form-control" value="{{ old('title', $course->title) }}" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Kategori</label><select name="category_id" class="form-select" required>
                <option value="">-- pilih --</option>
                @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id', $course->category_id) == $cat->id)>{{ $cat->name }}</option>@endforeach
            </select></div>
        </div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="4" class="form-control">{{ old('description', $course->description) }}</textarea></div>
        <div class="form-check mb-3"><input type="checkbox" name="is_published" value="1" id="pub" class="form-check-input" @checked(old('is_published', $course->is_published))><label class="form-check-label" for="pub">Publikasikan (terlihat oleh mahasiswa)</label></div>
        <button class="btn btn-brand">Simpan</button> <a href="{{ route('courses.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@endsection
