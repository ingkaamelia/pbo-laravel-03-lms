@extends('layouts.app')
@section('content')
<h3 class="mb-4">Dashboard Dosen</h3>
<div class="row g-3 mb-4">
    @foreach ([['Mahasiswa', $students, 'bi-people'], ['Kelas', $courses, 'bi-journal-bookmark'], ['Pendaftaran', $enrollments, 'bi-person-check'], ['Tugas menunggu dinilai', $pending, 'bi-hourglass-split']] as [$label, $value, $icon])
        <div class="col-6 col-md-3"><div class="card"><div class="card-body">
            <div class="text-muted small"><i class="bi {{ $icon }}"></i> {{ $label }}</div>
            <div class="stat-number">{{ $value }}</div>
        </div></div></div>
    @endforeach
</div>
<div class="card"><div class="card-body">
    <h5>Pengumpulan tugas terbaru</h5>
    <div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Mahasiswa</th><th>Tugas</th><th>Kelas</th><th>Dikirim</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($recent as $s)
            <tr>
                <td>{{ $s->user->name }}</td>
                <td><a href="{{ route('assignments.show', $s->assignment) }}">{{ $s->assignment->title }}</a></td>
                <td>{{ $s->assignment->course->code }}</td>
                <td>{{ $s->submitted_at->format('d M Y H:i') }} @if($s->is_late)<span class="badge text-bg-warning">Terlambat</span>@endif</td>
                <td>{!! $s->graded_at ? '<span class="badge text-bg-success">Dinilai</span>' : '<span class="badge text-bg-secondary">Menunggu</span>' !!}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted">Belum ada pengumpulan.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div></div>
@endsection
