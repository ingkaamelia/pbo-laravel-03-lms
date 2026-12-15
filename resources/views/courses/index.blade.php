@extends('layouts.app')
@section('title', 'Kursusku')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Kursusku</h3>
    @if (auth()->user()->isAdmin())<a href="{{ route('courses.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Kursus baru</a>@endif
</div>
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau kode mata kuliah..."></div>
    <div class="col-md-4"><select name="category_id" class="form-select">
        <option value="">Semua kategori</option>
        @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>@endforeach
    </select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Filter</button></div>
</form>
<div class="row g-3">
@forelse ($courses as $c)
    @php $joined = in_array($c->id, $enrolledIds); @endphp
    <div class="col-md-6 col-xl-4"><div class="card h-100">
        <div class="course-cover"><i class="bi bi-journal-richtext"></i></div>
        <div class="card-body d-flex flex-column">
            <div class="small text-muted">{{ $c->code }} · {{ $c->category->name }}</div>
            <h5 class="mt-1"><a href="{{ route('courses.show', $c) }}" class="text-decoration-none">{{ $c->title }}</a>
                @unless($c->is_published)<span class="badge text-bg-secondary">Draft</span>@endunless</h5>
            <p class="text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($c->description, 100) }}</p>
            <div class="small mb-2"><i class="bi bi-person"></i> {{ $c->instructor->name }} · {{ $c->modules_count }} aktivitas · {{ $c->students_count }} peserta</div>
            <a href="{{ route('courses.show', $c) }}" class="btn btn-sm {{ $joined ? 'btn-brand' : 'btn-outline-primary' }}">{{ $joined ? 'Lanjut belajar' : 'Lihat kursus' }}</a>
        </div>
    </div></div>
@empty
    <p class="text-muted">Tidak ada kursus yang cocok.</p>
@endforelse
</div>
<div class="mt-4">{{ $courses->links() }}</div>
@endsection
