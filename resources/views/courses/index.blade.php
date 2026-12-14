@extends('layouts.app')
@section('title', 'Kelas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Katalog Kelas</h3>
    @if (auth()->user()->isAdmin())<a href="{{ route('courses.create') }}" class="btn btn-brand">+ Kelas baru</a>@endif
</div>
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau kode kelas..."></div>
    <div class="col-md-4"><select name="category_id" class="form-select">
        <option value="">Semua kategori</option>
        @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>@endforeach
    </select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Filter</button></div>
</form>
<div class="row g-3">
@forelse ($courses as $c)
    <div class="col-md-4"><div class="card h-100"><div class="card-body d-flex flex-column">
        <div class="small text-muted">{{ $c->code }} · {{ $c->category->name }}</div>
        <h5 class="mt-1">{{ $c->title }} @unless($c->is_published)<span class="badge text-bg-secondary">Draft</span>@endunless</h5>
        <p class="text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($c->description, 100) }}</p>
        <div class="small mb-2"><i class="bi bi-person"></i> {{ $c->instructor->name }} · {{ $c->modules_count }} materi · {{ $c->students_count }} peserta</div>
        <a href="{{ route('courses.show', $c) }}" class="btn btn-sm {{ in_array($c->id, $enrolledIds) ? 'btn-brand' : 'btn-outline-primary' }}">
            {{ in_array($c->id, $enrolledIds) ? 'Lanjut belajar' : 'Lihat kelas' }}</a>
    </div></div></div>
@empty
    <p class="text-muted">Tidak ada kelas yang cocok.</p>
@endforelse
</div>
<div class="mt-4">{{ $courses->links() }}</div>
@endsection
