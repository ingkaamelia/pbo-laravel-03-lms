@extends('layouts.app')
@section('title', 'Tugas')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="d-flex justify-content-between mb-3"><h3>Daftar Tugas</h3>
    @if ($admin)<a href="{{ route('assignments.create') }}" class="btn btn-brand">+ Tugas</a>@endif</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul tugas..."></div>
    <div class="col-md-5"><select name="course_id" class="form-select"><option value="">Semua kelas</option>
        @foreach ($courses as $c)<option value="{{ $c->id }}" @selected(request('course_id') == $c->id)>{{ $c->title }}</option>@endforeach</select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Filter</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Tugas</th><th>Kelas</th><th>Batas waktu</th>@unless($admin)<th>Status</th><th>Nilai</th>@endunless</tr></thead>
    <tbody>
    @forelse ($assignments as $a)
        @php $s = $submissions[$a->id] ?? null; @endphp
        <tr>
            <td><a href="{{ route('assignments.show', $a) }}">{{ $a->title }}</a></td>
            <td>{{ $a->course->code }}</td>
            <td>{{ $a->due_at->format('d M Y H:i') }}</td>
            @unless($admin)
                <td>@if(! $s)<span class="badge text-bg-secondary">Belum dikumpulkan</span>@elseif($s->graded_at)<span class="badge text-bg-success">Dinilai</span>@else<span class="badge text-bg-info">Dikirim</span>@endif
                    @if($s && $s->is_late)<span class="badge text-bg-warning">Terlambat</span>@endif</td>
                <td>{{ $s?->score ?? '-' }} / {{ $a->max_score }}</td>
            @endunless
        </tr>
    @empty
        <tr><td colspan="5" class="text-muted p-3">Tidak ada tugas.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $assignments->links() }}</div>
@endsection
