@extends('layouts.app')
@section('content')
<h3 class="mb-4">Halo, {{ auth()->user()->name }} 👋</h3>
@foreach ($openAttendance as $oa)
    <div class="alert alert-success d-flex justify-content-between align-items-center">
        <span><i class="bi bi-check2-circle"></i> Presensi <strong>{{ $oa->course->code }}</strong> pertemuan {{ $oa->meeting_number }} sedang dibuka.</span>
        <a href="{{ route('attendance.index', $oa->course) }}" class="btn btn-sm btn-brand">Presensi sekarang</a>
    </div>
@endforeach
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body">
        <div class="text-muted small">Kelas diikuti</div><div class="stat-number">{{ $courses->count() }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body">
        <div class="text-muted small">Rata-rata nilai tugas</div><div class="stat-number">{{ $average ?? '-' }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body">
        <div class="text-muted small">Tugas mendatang</div><div class="stat-number">{{ $upcoming->count() }}</div></div></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <h5>Progres belajar</h5>
            @forelse ($courses as $c)
                <div class="mb-3">
                    <div class="d-flex justify-content-between"><a href="{{ route('courses.show', $c) }}">{{ $c->title }}</a><span>{{ $c->progress }}%</span></div>
                    <div class="progress"><div class="progress-bar" style="width: {{ $c->progress }}%"></div></div>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada kelas. <a href="{{ route('courses.index') }}">Cari kelas</a></p>
            @endforelse
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h5>Jadwal UTS / UAS</h5>
            <ul class="list-group list-group-flush mb-3">
            @forelse ($exams as $e)
                <li class="list-group-item px-0"><span class="badge text-bg-dark">{{ $e->examLabel() }}</span>
                    <a href="{{ route('modules.show', [$e->course, $e]) }}">{{ $e->title }}</a>
                    <div class="small text-muted">{{ $e->course->code }} · {{ $e->opens_at ? $e->opens_at->translatedFormat('d M Y H:i') : 'kapan saja' }}{{ $e->closes_at ? ' s/d '.$e->closes_at->translatedFormat('d M Y H:i') : '' }}</div></li>
            @empty
                <li class="list-group-item px-0 text-muted">Belum ada jadwal ujian.</li>
            @endforelse
            </ul>
            <h5>Tugas yang belum dikumpulkan</h5>
            <ul class="list-group list-group-flush">
            @forelse ($upcoming as $a)
                <li class="list-group-item px-0"><a href="{{ route('assignments.show', $a) }}">{{ $a->title }}</a>
                    <div class="small text-muted">{{ $a->course->code }} · batas {{ $a->due_at->format('d M Y H:i') }}</div></li>
            @empty
                <li class="list-group-item px-0 text-muted">Tidak ada.</li>
            @endforelse
            </ul>
        </div></div>
    </div>
</div>
@endsection
