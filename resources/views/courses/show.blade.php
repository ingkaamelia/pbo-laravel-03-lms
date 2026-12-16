@extends('layouts.app')
@section('title', $course->title)
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="card mb-4"><div class="card-body">
    <div class="d-flex justify-content-between flex-wrap gap-2">
        <div>
            <div class="small text-muted">{{ $course->code }} · {{ $course->category->name }}</div>
            <h3>{{ $course->title }}</h3>
            <p class="mb-1">{{ $course->description }}</p>
            <div class="small text-muted"><i class="bi bi-person"></i> {{ $course->instructor->name }}</div>
        </div>
        <div class="text-end">
            @if ($admin)
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <a href="{{ route('attendance.index', $course) }}" class="btn btn-sm btn-outline-primary">Absensi</a>
                <form method="POST" action="{{ route('courses.destroy', $course) }}" class="d-inline" onsubmit="return confirm('Hapus kelas beserta isinya?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            @elseif ($enrolled)
                <a href="{{ route('attendance.index', $course) }}" class="btn btn-sm btn-outline-primary mb-2">Absensi</a>
                <form method="POST" action="{{ route('courses.unenroll', $course) }}" onsubmit="return confirm('Keluar dari kelas ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-secondary">Keluar kelas</button></form>
            @else
                <form method="POST" action="{{ route('courses.enroll', $course) }}">@csrf<button class="btn btn-brand">Daftar kelas</button></form>
            @endif
        </div>
    </div>
    @if ($enrolled && ! $admin)
        <div class="mt-3">
            <div class="d-flex justify-content-between small"><span>Progres belajar</span><span>{{ $percentage }}%</span></div>
            <div class="progress" style="height: 10px"><div class="progress-bar" style="width: {{ $percentage }}%"></div></div>
        </div>
    @endif
</div></div>

@if ($enrolled)
<div class="card mb-4"><div class="card-body">
    <h5><i class="bi bi-megaphone"></i> Pengumuman</h5>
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
        <p class="text-muted mb-0">Belum ada pengumuman.</p>
    @endforelse
</div></div>
@endif

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between mb-2"><h5>Materi</h5>
                @if ($admin)<a href="{{ route('modules.create', $course) }}" class="btn btn-sm btn-brand">+ Materi</a>@endif</div>
            <ul class="list-group list-group-flush">
            @forelse ($course->modules as $m)
                @php $done = isset($completions[$m->id]) && $completions[$m->id]->completed; @endphp
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div>
                        <i class="bi {{ $m->type === 'video' ? 'bi-play-circle' : 'bi-patch-question' }}"></i>
                        @if ($enrolled)<a href="{{ route('modules.show', [$course, $m]) }}">{{ $m->position }}. {{ $m->title }}</a>@else {{ $m->position }}. {{ $m->title }} @endif
                        <span class="badge text-bg-light">{{ strtoupper($m->type) }}</span>
                        @if ($m->examType() === 'uts')
                            <span class="badge text-bg-danger">Ujian Tengah Semester</span>
                        @elseif ($m->examType() === 'uas')
                            <span class="badge text-bg-danger">Ujian Akhir Semester</span>
                        @endif
                        @if ($done)<span class="badge text-bg-success">Selesai</span>@endif
                    </div>
                    @if ($admin)
                    <div>
                        <a href="{{ route('modules.edit', [$course, $m]) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('modules.destroy', [$course, $m]) }}" class="d-inline" onsubmit="return confirm('Hapus materi?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                    </div>
                    @endif
                </li>
            @empty
                <li class="list-group-item px-0 text-muted">Belum ada materi.</li>
            @endforelse
            </ul>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between mb-2"><h5>Tugas</h5>
                @if ($admin)<a href="{{ route('assignments.create', ['course_id' => $course->id]) }}" class="btn btn-sm btn-brand">+ Tugas</a>@endif</div>
            <ul class="list-group list-group-flush">
            @forelse ($course->assignments as $a)
                <li class="list-group-item px-0"><a href="{{ route('assignments.show', $a) }}">{{ $a->title }}</a>
                    <div class="small text-muted">Batas: {{ $a->due_at->format('d M Y H:i') }}</div></li>
            @empty
                <li class="list-group-item px-0 text-muted">Belum ada tugas.</li>
            @endforelse
            </ul>
        </div></div>
    </div>
</div>
@endsection
