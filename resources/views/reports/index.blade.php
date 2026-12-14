@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<h3 class="mb-3">Laporan Progres & Nilai</h3>
<div class="card"><div class="card-body p-0"><table class="table mb-0 align-middle">
    <thead><tr><th>Kode</th><th>Kelas</th><th>Peserta</th><th></th></tr></thead>
    <tbody>
    @forelse ($courses as $c)
        <tr><td>{{ $c->code }}</td><td>{{ $c->title }}</td><td>{{ $c->students_count }}</td>
            <td class="text-end"><a href="{{ route('reports.show', $c) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                <a href="{{ route('reports.csv', $c) }}" class="btn btn-sm btn-outline-success">CSV</a></td></tr>
    @empty
        <tr><td colspan="4" class="p-3 text-muted">Belum ada kelas.</td></tr>
    @endforelse
    </tbody></table></div></div>
@endsection
