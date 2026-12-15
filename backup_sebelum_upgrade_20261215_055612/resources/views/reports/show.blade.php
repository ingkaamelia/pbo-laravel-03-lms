@extends('layouts.app')
@section('title', 'Laporan ' . $course->code)
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Laporan: {{ $course->title }}</h3>
    <div><a href="{{ route('reports.csv', $course) }}" class="btn btn-outline-success">Unduh CSV</a>
        <button class="btn btn-outline-secondary d-print-none" onclick="window.print()">Cetak</button></div></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>NPM</th><th>Nama</th><th>Progres</th><th>Presensi</th><th>Rata-rata tugas</th><th>Rata-rata kuis</th><th>UTS</th><th>UAS</th><th>Nilai akhir</th><th>Huruf</th></tr></thead>
    <tbody>
    @forelse ($rows as $r)
        <tr><td>{{ $r['npm'] }}</td><td>{{ $r['name'] }}</td><td>{{ $r['progress'] }}%</td><td>{{ $r['attendance'] !== null ? $r['attendance'].'%' : '-' }}</td>
            <td>{{ $r['assignment_avg'] ?? '-' }}</td><td>{{ $r['quiz_avg'] ?? '-' }}</td><td>{{ $r['uts'] ?? '-' }}</td><td>{{ $r['uas'] ?? '-' }}</td>
            <td>{{ $r['final'] ?? '-' }}</td><td><span class="badge text-bg-primary">{{ $r['letter'] }}</span></td></tr>
    @empty
        <tr><td colspan="10" class="p-3 text-muted">Belum ada peserta.</td></tr>
    @endforelse
    </tbody></table></div></div>
@endsection
