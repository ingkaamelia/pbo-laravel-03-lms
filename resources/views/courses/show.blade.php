@extends('layouts.app')
@section('title', $course->title)
@section('breadcrumb')<a href="{{ route('dashboard') }}">Beranda</a> / <a href="{{ route('courses.index') }}">Kursusku</a> / {{ $course->code }}@endsection
@section('content')
@php
    $admin = auth()->user()->isAdmin();
    $mods = $course->modules;
    $groups = [
        ['Materi Pembelajaran', $mods->where('type', 'video')],
        ['Kuis', $mods->filter(fn ($m) => $m->type === 'quiz' && $m->examType() === 'kuis')],
        ['Ujian Tengah Semester (UTS)', $mods->filter(fn ($m) => $m->type === 'quiz' && $m->examType() === 'uts')],
        ['Ujian Akhir Semester (UAS)', $mods->filter(fn ($m) => $m->type === 'quiz' && $m->examType() === 'uas')],
    ];
@endphp

<div class="card mb-3"><div class="card-body">
    <div class="d-flex justify-content-between flex-wrap gap-2">
        <div>
            <div class="small text-muted">{{ $course->code }} · {{ $course->category->name }}</div>
            <h3 class="mb-1">{{ $course->title }}</h3>
            <p class="mb-1">{{ $course->description }}</p>
            <div class="small text-muted"><i class="bi bi-person"></i> {{ $course->instructor->name }}</div>
        </div>
        <div class="text-end">
            @if ($admin)
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="{{ route('courses.destroy', $course) }}" class="d-inline" onsubmit="return confirm('Hapus kursus beserta isinya?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            @elseif ($enrolled)
                <form method="POST" action="{{ route('courses.unenroll', $course) }}" onsubmit="return confirm('Keluar dari kursus ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-secondary">Keluar kursus</button></form>
            @else
                <form method="POST" action="{{ route('courses.enroll', $course) }}">@csrf<button class="btn btn-brand">Daftar kursus</button></form>
            @endif
        </div>
    </div>
</div></div>

@include('courses.partials.tabs', ['course' => $course, 'active' => 'kursus'])

<div class="row g-4">
    <div class="col-lg-8">
        @if ($admin)
            <div class="mb-3"><a href="{{ route('modules.create', $course) }}" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah aktivitas (materi / kuis / UTS / UAS)</a></div>
        @endif

        @foreach ($groups as [$label, $items])
            <div class="section-box mb-3">
                <h5 class="section-title">{{ $label }}</h5>
                @forelse ($items as $m)
                    @include('courses.partials.module-row', ['m' => $m, 'course' => $course, 'enrolled' => $enrolled, 'admin' => $admin, 'completions' => $completions])
                @empty
                    <div class="activity text-muted small">Belum ada.</div>
                @endforelse
            </div>
        @endforeach
    </div>

    <div class="col-lg-4">
        @if ($enrolled && ! $admin)
        <div class="card mb-3"><div class="card-body">
            <h6>Progres belajar</h6>
            <div class="d-flex justify-content-between small"><span>Aktivitas selesai</span><span>{{ $percentage }}%</span></div>
            <div class="progress mb-3"><div class="progress-bar" style="width: {{ $percentage }}%"></div></div>
            <h6>Kehadiran</h6>
            @if ($attendance && $attendance['total'] > 0)
                <div class="d-flex justify-content-between small"><span>{{ $attendance['hadir'] }} dari {{ $attendance['total'] }} pertemuan</span><span>{{ $attendance['percent'] }}%</span></div>
                <div class="progress mb-2"><div class="progress-bar bg-success" style="width: {{ $attendance['percent'] }}%"></div></div>
            @else
                <div class="small text-muted mb-2">Belum ada pertemuan.</div>
            @endif
            <a href="{{ route('attendance.index', $course) }}" class="btn btn-sm btn-outline-primary">Buka presensi</a>
        </div></div>
        @elseif ($admin)
        <div class="card mb-3"><div class="card-body">
            <h6>Presensi</h6>
            <p class="small text-muted mb-2">{{ $course->attendanceSessions->count() }} pertemuan tercatat.</p>
            <a href="{{ route('attendance.index', $course) }}" class="btn btn-sm btn-brand">Kelola presensi</a>
        </div></div>
        @endif

        <div class="section-box mb-3">
            <h5 class="section-title">Tugas</h5>
            @forelse ($course->assignments as $a)
                <div class="activity"><span class="ico ico-tugas"><i class="bi bi-journal-check"></i></span>
                    <div><a href="{{ route('assignments.show', $a) }}" class="fw-semibold">{{ $a->title }}</a>
                        <div class="small text-muted">Batas: {{ $a->due_at->format('d M Y H:i') }}</div></div></div>
            @empty
                <div class="activity text-muted small">Belum ada tugas.</div>
            @endforelse
            @if ($admin)<div class="activity"><a href="{{ route('assignments.create', ['course_id' => $course->id]) }}" class="btn btn-sm btn-brand">+ Tugas</a></div>@endif
        </div>

        @if ($enrolled)
        <div class="card"><div class="card-body">
            <h6><i class="bi bi-megaphone"></i> Pengumuman</h6>
            @if ($admin)
                <form method="POST" action="{{ route('announcements.store', $course) }}" class="mb-3">@csrf
                    <input name="title" class="form-control mb-2" placeholder="Judul pengumuman" required>
                    <textarea name="body" rows="2" class="form-control mb-2" placeholder="Isi pengumuman" required></textarea>
                    <button class="btn btn-sm btn-brand">Posting</button>
                </form>
            @endif
            @forelse ($course->announcements->take(5) as $n)
                <div class="border-start border-3 border-primary ps-3 mb-3">
                    <strong>{{ $n->title }}</strong>
                    <div class="small text-muted">{{ $n->author->name }} · {{ $n->created_at->diffForHumans() }}</div>
                    <div>{!! nl2br(e($n->body)) !!}</div>
                    @if ($admin)
                        <form method="POST" action="{{ route('announcements.destroy', $n) }}" class="d-inline" onsubmit="return confirm('Hapus pengumuman?')">@csrf @method('DELETE')
                            <button class="btn btn-link btn-sm text-danger p-0">hapus</button></form>
                    @endif
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada pengumuman.</p>
            @endforelse
        </div></div>
        @endif
    </div>
</div>
@endsection
