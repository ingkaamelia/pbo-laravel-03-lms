@extends('layouts.app')
@section('title', 'Pertemuan ' . $session->meeting_number)
@section('breadcrumb')<a href="{{ route('dashboard') }}">Beranda</a> / <a href="{{ route('courses.index') }}">Kursusku</a> / <a href="{{ route('courses.show', $course) }}">{{ $course->code }}</a> / <a href="{{ route('attendance.index', $course) }}">Presensi</a> / Pertemuan {{ $session->meeting_number }}@endsection
@section('content')
<div class="card mb-3"><div class="card-body d-flex justify-content-between flex-wrap gap-2 align-items-center">
    <div>
        <div class="small text-muted">{{ $course->code }} · Pertemuan {{ $session->meeting_number }} · {{ $session->meeting_date->translatedFormat('l, d F Y') }}</div>
        <h4 class="mb-0">{{ $session->title }}</h4>
    </div>
    <form method="POST" action="{{ route('attendance.toggle', [$course, $session]) }}">@csrf
        <span class="me-2">@if($session->is_open)<span class="pill text-bg-success">Presensi dibuka</span>@else<span class="pill text-bg-secondary">Presensi ditutup</span>@endif</span>
        <button class="btn btn-sm {{ $session->is_open ? 'btn-outline-secondary' : 'btn-brand' }}">{{ $session->is_open ? 'Tutup presensi' : 'Buka presensi' }}</button>
    </form>
</div></div>

<form method="POST" action="{{ route('attendance.update', [$course, $session]) }}">@csrf @method('PUT')
<div class="section-box mb-3">
    <h5 class="section-title">Daftar kehadiran peserta</h5>
    <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>NPM</th><th>Nama</th><th>Status</th><th>Catatan</th><th>Waktu</th></tr></thead>
        <tbody>
        @forelse ($students as $st)
            @php $r = $records[$st->id] ?? null; $cur = $r->status ?? 'alpa'; @endphp
            <tr>
                <td>{{ $st->npm }}</td><td>{{ $st->name }}</td>
                <td>
                    @foreach (\App\Models\Attendance::STATUSES as $key => $label)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status[{{ $st->id }}]" id="s{{ $st->id }}{{ $key }}" value="{{ $key }}" @checked($cur === $key)>
                            <label class="form-check-label" for="s{{ $st->id }}{{ $key }}">{{ $label }}</label>
                        </div>
                    @endforeach
                </td>
                <td><input name="note[{{ $st->id }}]" class="form-control form-control-sm" maxlength="150" value="{{ $r->note ?? '' }}"></td>
                <td class="small text-muted">{{ $r?->recorded_at?->format('d M H:i') ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted p-3">Belum ada mahasiswa yang terdaftar di kursus ini.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@if ($students->count())<button class="btn btn-brand">Simpan presensi</button>@endif
<a href="{{ route('attendance.index', $course) }}" class="btn btn-light">Kembali</a>
</form>
@endsection
