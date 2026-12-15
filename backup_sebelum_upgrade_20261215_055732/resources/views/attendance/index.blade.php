@extends('layouts.app')
@section('title', 'Presensi ' . $course->code)
@section('breadcrumb')<a href="{{ route('dashboard') }}">Beranda</a> / <a href="{{ route('courses.index') }}">Kursusku</a> / <a href="{{ route('courses.show', $course) }}">{{ $course->code }}</a> / Presensi
@endsection
@section('content')
@php
    $admin = auth()->user()->isAdmin();
    $badge = ['hadir' => 'success', 'izin' => 'info', 'sakit' => 'warning', 'alpa' => 'danger'];
@endphp
<div class="card mb-3"><div class="card-body">
    <div class="small text-muted">{{ $course->code }}</div>
    <h3 class="mb-0">{{ $course->title }}</h3>
</div></div>

@include('courses.partials.tabs', ['course' => $course, 'active' => 'presensi'])

@if ($admin)
    {{-- ================= DOSEN ================= --}}
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card"><div class="card-body">
                <h5>Tambah pertemuan</h5>
                <form method="POST" action="{{ route('attendance.store', $course) }}">@csrf
                    <div class="mb-2"><label class="form-label">Pertemuan ke-</label>
                        <input type="number" name="meeting_number" min="1" max="60" class="form-control" value="{{ old('meeting_number', $nextNumber) }}" required></div>
                    <div class="mb-2"><label class="form-label">Topik / judul</label>
                        <input name="title" class="form-control" value="{{ old('title') }}" placeholder="mis. Pengenalan Class dan Object" required></div>
                    <div class="mb-3"><label class="form-label">Tanggal</label>
                        <input type="date" name="meeting_date" class="form-control" value="{{ old('meeting_date', now()->toDateString()) }}" required></div>
                    <button class="btn btn-brand w-100">Simpan pertemuan</button>
                </form>
            </div></div>
        </div>
        <div class="col-lg-8">
            <div class="section-box mb-4">
                <h5 class="section-title">Daftar pertemuan</h5>
                <div class="table-responsive"><table class="table align-middle mb-0">
                    <thead><tr><th>#</th><th>Topik</th><th>Tanggal</th><th>Status</th><th>Hadir</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($sessions as $s)
                        <tr>
                            <td>{{ $s->meeting_number }}</td>
                            <td><a href="{{ route('attendance.show', [$course, $s]) }}">{{ $s->title }}</a></td>
                            <td>{{ $s->meeting_date->translatedFormat('d M Y') }}</td>
                            <td>@if($s->is_open)<span class="pill text-bg-success">Dibuka</span>@else<span class="pill text-bg-secondary">Ditutup</span>@endif</td>
                            <td>{{ collect($matrix)->filter(fn ($row) => isset($row[$s->id]) && $row[$s->id]->status === 'hadir')->count() }} / {{ $students->count() }}</td>
                            <td class="text-nowrap text-end">
                                <form method="POST" action="{{ route('attendance.toggle', [$course, $s]) }}" class="d-inline">@csrf
                                    <button class="btn btn-sm {{ $s->is_open ? 'btn-outline-secondary' : 'btn-brand' }}">{{ $s->is_open ? 'Tutup' : 'Buka presensi' }}</button></form>
                                <a href="{{ route('attendance.show', [$course, $s]) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                                <form method="POST" action="{{ route('attendance.destroy', [$course, $s]) }}" class="d-inline" onsubmit="return confirm('Hapus pertemuan beserta data presensinya?')">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted p-3">Belum ada pertemuan.</td></tr>
                    @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>

    <div class="section-box">
        <h5 class="section-title">Rekap kehadiran</h5>
        <div class="table-responsive"><table class="table table-sm align-middle mb-0 text-center">
            <thead><tr><th class="text-start">NPM</th><th class="text-start">Nama</th>
                @foreach ($sessions as $s)<th>P{{ $s->meeting_number }}</th>@endforeach
                <th>%</th></tr></thead>
            <tbody>
            @forelse ($students as $st)
                @php $hadir = 0; @endphp
                <tr><td class="text-start">{{ $st->npm }}</td><td class="text-start">{{ $st->name }}</td>
                    @foreach ($sessions as $s)
                        @php $r = $matrix[$st->id][$s->id] ?? null; $hadir += ($r && $r->status === 'hadir') ? 1 : 0; @endphp
                        <td>@if($r)<span class="badge text-bg-{{ $badge[$r->status] }}">{{ strtoupper(substr($r->status, 0, 1)) }}</span>@else<span class="text-muted">-</span>@endif</td>
                    @endforeach
                    <td>{{ $sessions->count() ? round($hadir / $sessions->count() * 100) : 0 }}%</td></tr>
            @empty
                <tr><td colspan="{{ $sessions->count() + 3 }}" class="text-muted p-3 text-start">Belum ada peserta.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="small text-muted p-2">H = Hadir · I = Izin · S = Sakit · A = Alpa · "-" = belum tercatat (dihitung tidak hadir).</div>
    </div>
@else
    {{-- ================= MAHASISWA ================= --}}
    <div class="row g-3 mb-4">
        @foreach ([['Hadir', 'hadir', 'success'], ['Izin', 'izin', 'info'], ['Sakit', 'sakit', 'warning'], ['Alpa', 'alpa', 'danger']] as [$lbl, $key, $col])
            <div class="col-6 col-md-3"><div class="card"><div class="card-body py-3">
                <div class="small text-muted">{{ $lbl }}</div><div class="stat-number text-{{ $col === 'warning' ? 'warning' : ($col === 'info' ? 'info' : $col) }}">{{ $summary[$key] }}</div>
            </div></div></div>
        @endforeach
    </div>
    <div class="section-box">
        <h5 class="section-title">Presensi saya @if($summary['percent'] !== null)<span class="float-end small">Kehadiran {{ $summary['percent'] }}%</span>@endif</h5>
        <div class="table-responsive"><table class="table align-middle mb-0">
            <thead><tr><th>#</th><th>Topik</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($sessions as $s)
                @php $r = $mine[$s->id] ?? null; @endphp
                <tr>
                    <td>{{ $s->meeting_number }}</td>
                    <td>{{ $s->title }}</td>
                    <td>{{ $s->meeting_date->translatedFormat('d M Y') }}</td>
                    <td>@if($r)<span class="badge text-bg-{{ $badge[$r->status] }}">{{ \App\Models\Attendance::STATUSES[$r->status] }}</span>
                        @if($r->note)<div class="small text-muted">{{ $r->note }}</div>@endif
                        @else<span class="text-muted small">Belum presensi</span>@endif</td>
                    <td class="text-end">
                        @if ($s->is_open && (! $r || $r->status === 'alpa'))
                            <form method="POST" action="{{ route('attendance.present', [$course, $s]) }}">@csrf
                                <button class="btn btn-sm btn-brand"><i class="bi bi-check2-circle"></i> Hadir</button></form>
                        @elseif ($s->is_open)<span class="pill text-bg-success">Sesi dibuka</span>
                        @else<span class="pill text-bg-secondary">Ditutup</span>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted p-3">Belum ada pertemuan.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
@endif
@endsection
