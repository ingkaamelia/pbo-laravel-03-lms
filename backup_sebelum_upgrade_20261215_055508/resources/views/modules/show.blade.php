@extends('layouts.app')
@section('title', $module->title)
@section('content')
<a href="{{ route('courses.show', $course) }}" class="small">&larr; {{ $course->title }}</a>
<div class="card mt-2"><div class="card-body">
    {{-- Polimorfisme: $content adalah VideoModule atau QuizModule, method yang dipanggil sama --}}
    <div class="small text-muted">{{ $content->summary() }}</div>
    <h3 class="mb-3">{{ $module->title }}</h3>
    @if ($module->description)<p>{{ $module->description }}</p>@endif

    @if ($content->type() === 'video')
        @if (str_contains($content->embedUrl(), '/embed/'))
            <div class="ratio ratio-16x9 mb-3"><iframe src="{{ $content->embedUrl() }}" allowfullscreen title="{{ $module->title }}"></iframe></div>
        @else
            <div class="alert alert-warning">Video belum diatur dengan benar. <a href="{{ $content->getVideoUrl() }}" target="_blank" rel="noopener">Buka tautan video</a>
                @if (auth()->user()->isAdmin()) &middot; <a href="{{ route('modules.edit', [$course, $module]) }}">Ganti URL video</a>@endif</div>
        @endif
        @if ($completion && $completion->completed)
            <span class="badge text-bg-success fs-6">Sudah selesai ✔</span>
        @elseif (! auth()->user()->isAdmin())
            <form method="POST" action="{{ route('modules.complete', [$course, $module]) }}">@csrf
                <button class="btn btn-brand">Tandai selesai</button></form>
        @endif
    @else
        <div class="alert alert-info">
            Nilai kelulusan: <strong>{{ $content->getPassingScore() }}</strong> · {{ count($content->getQuestions()) }} soal · total {{ $content->totalPoints() }} poin.
            @if ($completion) Nilai terbaik Anda: <strong>{{ $completion->score }}</strong> ({{ $completion->attempts }}x percobaan). @endif
        </div>
        <form method="POST" action="{{ route('modules.quiz', [$course, $module]) }}">@csrf
            @foreach ($content->getQuestions() as $i => $q)
                <div class="mb-4">
                    <div class="fw-semibold">{{ $i + 1 }}. {{ $q->getText() }} <span class="text-muted small">({{ $q->getPoints() }} poin)</span></div>
                    @foreach ($q->getOptions() as $key => $label)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="answers[{{ $q->getId() }}]" id="q{{ $q->getId() }}{{ $key }}" value="{{ $key }}">
                            <label class="form-check-label" for="q{{ $q->getId() }}{{ $key }}">{{ strtoupper($key) }}. {{ $label }}</label>
                        </div>
                    @endforeach
                </div>
            @endforeach
            @if (count($content->getQuestions()))
                <button class="btn btn-brand">Kirim jawaban</button>
            @else
                <p class="text-muted">Belum ada soal pada kuis ini.</p>
            @endif
        </form>
    @endif
</div></div>
@endsection
