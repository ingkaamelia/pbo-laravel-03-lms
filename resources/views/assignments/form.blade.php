@extends('layouts.app')
@section('title', 'Form Tugas')
@section('content')
<div class="card"><div class="card-body">
    <h4>{{ $assignment->exists ? 'Edit' : 'Buat' }} Tugas</h4>
    <form method="POST" action="{{ $assignment->exists ? route('assignments.update', $assignment) : route('assignments.store') }}">
        @csrf @if($assignment->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Kelas</label><select name="course_id" class="form-select" required>
                <option value="">-- pilih --</option>
                @foreach ($courses as $c)<option value="{{ $c->id }}" @selected(old('course_id', $assignment->course_id) == $c->id)>{{ $c->code }} - {{ $c->title }}</option>@endforeach</select></div>
            <div class="col-md-6 mb-3"><label class="form-label">Judul</label><input name="title" class="form-control" value="{{ old('title', $assignment->title) }}" required></div>
        </div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="4" class="form-control">{{ old('description', $assignment->description) }}</textarea></div>
        <div class="row">
            <div class="col-md-5 mb-3"><label class="form-label">Batas waktu</label>
                <input type="datetime-local" name="due_at" class="form-control" value="{{ old('due_at', optional($assignment->due_at)->format('Y-m-d\TH:i')) }}" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Nilai maksimum</label><input type="number" name="max_score" min="1" class="form-control" value="{{ old('max_score', $assignment->max_score) }}" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Penalti terlambat (%)</label><input type="number" name="late_penalty_percent" min="0" max="100" class="form-control" value="{{ old('late_penalty_percent', $assignment->late_penalty_percent) }}" required></div>
        </div>
        <button class="btn btn-brand">Simpan</button> <a href="{{ route('assignments.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div>
@endsection
