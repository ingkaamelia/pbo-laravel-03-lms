@extends('layouts.app')
@section('title', $assignment->title)
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<a href="{{ route('courses.show', $assignment->course) }}" class="small">&larr; {{ $assignment->course->title }}</a>
<div class="card mt-2 mb-4"><div class="card-body">
    <div class="d-flex justify-content-between">
        <h3>{{ $assignment->title }}</h3>
        @if ($admin)<div>
            <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <form method="POST" action="{{ route('assignments.destroy', $assignment) }}" class="d-inline" onsubmit="return confirm('Hapus tugas?')">@csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button></form></div>@endif
    </div>
    <p>{!! nl2br(e($assignment->description)) !!}</p>
    <div class="small text-muted">Batas: <strong>{{ $assignment->due_at->format('d M Y H:i') }}</strong> · Nilai maks: {{ $assignment->max_score }} · Penalti terlambat: {{ $assignment->late_penalty_percent }}%</div>
</div></div>

@if (! $admin)
<div class="card"><div class="card-body">
    <h5>Pengumpulan Anda</h5>
    @if ($submission && $submission->graded_at)
        <div class="alert alert-success mb-3">Nilai: <strong>{{ $submission->score }}</strong> / {{ $assignment->max_score }}
            @if ($submission->is_late) (nilai awal {{ $submission->raw_score }}, terkena penalti terlambat) @endif
            @if ($submission->feedback)<div class="mt-1">Catatan dosen: {{ $submission->feedback }}</div>@endif</div>
    @endif
    @if ($submission) <p class="small text-muted">Terakhir dikirim: {{ $submission->submitted_at->format('d M Y H:i') }} @if($submission->is_late)<span class="badge text-bg-warning">Terlambat</span>@endif</p> @endif
    @unless ($submission && $submission->graded_at)
    <form method="POST" action="{{ route('assignments.submit', $assignment) }}" enctype="multipart/form-data">@csrf
        <div class="mb-3"><label class="form-label">Jawaban / keterangan</label><textarea name="content" rows="4" class="form-control">{{ old('content', $submission->content ?? '') }}</textarea></div>
        <div class="mb-3"><label class="form-label">Tautan (opsional, mis. GitHub/Drive)</label><input name="link_url" class="form-control" value="{{ old('link_url', $submission->link_url ?? '') }}"></div>
        <div class="mb-3"><label class="form-label">Lampiran tugas (PDF/dokumen/gambar/ZIP, maks. 10 MB)</label><input type="file" name="attachment" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.zip,.jpg,.jpeg,.png"><div class="form-text">Format yang diterima: PDF, Word, PowerPoint, Excel, teks, ZIP, JPG, PNG.</div></div>
        @if ($submission?->file_path)<p class="small">Lampiran saat ini: <a href="{{ asset('storage/'.$submission->file_path) }}" target="_blank" rel="noopener">Unduh berkas</a>. Unggah file baru untuk menggantinya.</p>@endif
        <button class="btn btn-brand">{{ $submission ? 'Kirim ulang' : 'Kumpulkan' }}</button>
    </form>
    @endunless
</div></div>
@else
<div class="card"><div class="card-body">
    <h5>Pengumpulan mahasiswa ({{ $submissions->count() }})</h5>
    @forelse ($submissions as $s)
        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between">
                <strong>{{ $s->user->name }} <span class="text-muted">({{ $s->user->npm }})</span></strong>
                <span class="small">{{ $s->submitted_at->format('d M Y H:i') }} @if($s->is_late)<span class="badge text-bg-warning">Terlambat</span>@endif</span>
            </div>
            <p class="mb-1 mt-2">{!! nl2br(e($s->content)) !!}</p>
            @if ($s->link_url)<a href="{{ $s->link_url }}" target="_blank" rel="noopener">{{ $s->link_url }}</a>@endif
            @if ($s->file_path)<div><a href="{{ asset('storage/'.$s->file_path) }}" target="_blank" rel="noopener">Unduh lampiran tugas</a></div>@endif
            <form method="POST" action="{{ route('submissions.grade', $s) }}" class="row g-2 mt-2">@csrf
                <div class="col-md-2"><input type="number" step="0.01" name="raw_score" class="form-control" placeholder="Nilai" value="{{ $s->raw_score }}" required></div>
                <div class="col-md-7"><input name="feedback" class="form-control" placeholder="Catatan" value="{{ $s->feedback }}"></div>
                <div class="col-md-3 d-grid"><button class="btn btn-outline-primary">{{ $s->graded_at ? 'Perbarui nilai' : 'Beri nilai' }}</button></div>
            </form>
            @if ($s->graded_at)<div class="small text-success mt-1">Nilai akhir: {{ $s->score }} / {{ $assignment->max_score }}</div>@endif
        </div>
    @empty
        <p class="text-muted mb-0">Belum ada pengumpulan.</p>
    @endforelse
</div></div>
@endif
@endsection
