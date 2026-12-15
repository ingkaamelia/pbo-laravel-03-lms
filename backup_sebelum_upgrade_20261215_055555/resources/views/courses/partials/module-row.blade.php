{{-- Baris aktivitas ala Moodle. Variabel: $m, $course, $enrolled, $admin, $completions --}}
@php
    $kind = $m->type === 'video' ? 'video' : $m->examType();
    $icons = ['video' => 'bi-play-circle-fill', 'kuis' => 'bi-patch-question-fill', 'uts' => 'bi-file-earmark-text-fill', 'uas' => 'bi-file-earmark-check-fill'];
    $c = $completions[$m->id] ?? null;
    $done = $c && $c->completed;
    $state = $m->type === 'quiz' ? $m->windowState() : null;
@endphp
<div class="activity">
    <span class="ico ico-{{ $kind }}"><i class="bi {{ $icons[$kind] }}"></i></span>
    <div class="flex-grow-1">
        @if ($enrolled)<a href="{{ route('modules.show', [$course, $m]) }}" class="fw-semibold">{{ $m->title }}</a>@else<span class="fw-semibold">{{ $m->title }}</span>@endif
        <span class="badge text-bg-light border">{{ $m->type === 'video' ? 'VIDEO' : strtoupper($m->examLabel()) }}</span>
        @if ($done)<span class="pill text-bg-success"><i class="bi bi-check-lg"></i> Selesai</span>@endif
        @if ($c && $c->score !== null && $m->type === 'quiz')<span class="pill text-bg-info">Nilai {{ $c->score }}</span>@endif
        @if ($state === 'belum-buka')<span class="pill text-bg-secondary">Belum dibuka</span>
        @elseif ($state === 'tutup' && ($m->closes_at))<span class="pill text-bg-dark">Ditutup</span>
        @elseif ($state === 'buka' && ($m->opens_at || $m->closes_at))<span class="pill text-bg-primary">Sedang dibuka</span>@endif
        @if ($m->type === 'quiz' && ($m->opens_at || $m->closes_at))
            <div class="small text-muted">
                @if ($m->opens_at)Buka: {{ $m->opens_at->translatedFormat('d M Y H:i') }}@endif
                @if ($m->opens_at && $m->closes_at) · @endif
                @if ($m->closes_at)Tutup: {{ $m->closes_at->translatedFormat('d M Y H:i') }}@endif
                @if ($m->max_attempts) · maks. {{ $m->max_attempts }}x percobaan @endif
            </div>
        @endif
    </div>
    @if ($admin)
    <div class="text-nowrap">
        <a href="{{ route('modules.edit', [$course, $m]) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        <form method="POST" action="{{ route('modules.destroy', [$course, $m]) }}" class="d-inline" onsubmit="return confirm('Hapus aktivitas ini?')">@csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
    </div>
    @endif
</div>
