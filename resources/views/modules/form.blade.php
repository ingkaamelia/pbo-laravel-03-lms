@extends('layouts.app')
@section('title', 'Form Materi')
@section('content')
<a href="{{ route('courses.show', $course) }}" class="small">&larr; {{ $course->title }}</a>
<div class="card mt-2 mb-4"><div class="card-body">
    <h4>{{ $module->exists ? 'Edit' : 'Tambah' }} Aktivitas</h4>
    <form method="POST" action="{{ $module->exists ? route('modules.update', [$course, $module]) : route('modules.store', $course) }}">
        @csrf @if($module->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Judul</label><input name="title" class="form-control" value="{{ old('title', $module->title) }}" required></div>
            <div class="col-md-3 mb-3"><label class="form-label">Tipe</label>
                <select name="type" id="type" class="form-select">
                    <option value="video" @selected(old('type', $module->type) === 'video')>Video</option>
                    <option value="quiz" @selected(old('type', $module->type) === 'quiz')>Kuis / Ujian (UTS, UAS)</option>
                </select></div>
            <div class="col-md-3 mb-3"><label class="form-label">Urutan</label><input type="number" name="position" min="1" class="form-control" value="{{ old('position', $module->position) }}" required></div>
        </div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="2" class="form-control">{{ old('description', $module->description) }}</textarea></div>
        <div id="video-fields" class="row">
            <div class="col-md-8 mb-3"><label class="form-label">URL video (YouTube)</label><input name="video_url" class="form-control" value="{{ old('video_url', $module->video_url) }}"></div>
            <div class="col-md-4 mb-3"><label class="form-label">Durasi (menit)</label><input type="number" name="duration_minutes" min="1" class="form-control" value="{{ old('duration_minutes', $module->duration_minutes) }}"></div>
        </div>
        <div id="quiz-fields" class="row">
            <div class="col-md-3 mb-3"><label class="form-label">Jenis</label>
                <select name="exam_type" class="form-select">
                    @foreach (\App\Models\CourseModule::EXAM_LABELS as $k => $label)
                        <option value="{{ $k }}" @selected(old('exam_type', $module->examType()) === $k)>{{ $label }}{{ $k === 'kuis' ? '' : ' (ujian)' }}</option>
                    @endforeach
                </select></div>
            <div class="col-md-3 mb-3"><label class="form-label">Nilai kelulusan (1-100)</label><input type="number" name="passing_score" min="1" max="100" class="form-control" value="{{ old('passing_score', $module->passing_score) }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label">Dibuka (opsional)</label><input type="datetime-local" name="opens_at" class="form-control" value="{{ old('opens_at', $module->opens_at?->format('Y-m-d\TH:i')) }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label">Ditutup (opsional)</label><input type="datetime-local" name="closes_at" class="form-control" value="{{ old('closes_at', $module->closes_at?->format('Y-m-d\TH:i')) }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label">Maks. percobaan</label><input type="number" name="max_attempts" min="1" max="10" class="form-control" value="{{ old('max_attempts', $module->max_attempts) }}" placeholder="kosong = tanpa batas"></div>
            <div class="col-md-9 mb-3 small text-muted align-self-end">Pilih jenis <strong>UTS</strong> atau <strong>UAS</strong> untuk ujian. Jika batas percobaan dikosongkan, UTS/UAS otomatis hanya boleh dikerjakan 1x. Di luar jadwal buka-tutup, mahasiswa tidak bisa mengerjakan.</div>
        </div>
        <button class="btn btn-brand">Simpan</button>
    </form>
</div></div>

@if ($module->exists && $module->type === 'quiz')
<div class="card"><div class="card-body">
    <h5>Soal kuis ({{ $module->questions->count() }})</h5>
    <ol class="mb-4">
        @foreach ($module->questions as $q)
            <li class="mb-2">{{ $q->question }} <span class="badge text-bg-light">{{ $q->points }} poin</span>
                <div class="small text-muted">A. {{ $q->option_a }} · B. {{ $q->option_b }} · C. {{ $q->option_c }} · D. {{ $q->option_d }} — <strong>Kunci: {{ strtoupper($q->correct_option) }}</strong></div>
                <form method="POST" action="{{ route('questions.destroy', $q) }}" class="d-inline" onsubmit="return confirm('Hapus soal?')">@csrf @method('DELETE')
                    <button class="btn btn-link btn-sm text-danger p-0">hapus</button></form>
            </li>
        @endforeach
    </ol>
    <h6>Tambah soal</h6>
    <form method="POST" action="{{ route('questions.store', [$course, $module]) }}">@csrf
        <div class="mb-2"><textarea name="question" rows="2" class="form-control" placeholder="Pertanyaan" required></textarea></div>
        <div class="row g-2 mb-2">
            @foreach (['a', 'b', 'c', 'd'] as $k)
                <div class="col-md-6"><input name="option_{{ $k }}" class="form-control" placeholder="Opsi {{ strtoupper($k) }}" required></div>
            @endforeach
        </div>
        <div class="row g-2">
            <div class="col-md-3"><select name="correct_option" class="form-select">@foreach (['a','b','c','d'] as $k)<option value="{{ $k }}">Kunci: {{ strtoupper($k) }}</option>@endforeach</select></div>
            <div class="col-md-3"><input type="number" name="points" value="1" min="1" class="form-control" required></div>
            <div class="col-md-3"><button class="btn btn-outline-primary">Tambah soal</button></div>
        </div>
    </form>
</div></div>
@endif
@endsection
@push('scripts')
<script>
    const typeSel = document.getElementById('type');
    function toggleFields() {
        document.getElementById('video-fields').style.display = typeSel.value === 'video' ? '' : 'none';
        document.getElementById('quiz-fields').style.display = typeSel.value === 'quiz' ? '' : 'none';
    }
    typeSel.addEventListener('change', toggleFields); toggleFields();
</script>
@endpush
