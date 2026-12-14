@extends('layouts.app')
@section('title', 'Sertifikat')
@section('content')
<div class="card border border-3 border-primary text-center my-4"><div class="card-body p-5">
    <div class="text-muted">SERTIFIKAT PENYELESAIAN</div>
    <p class="mt-4 mb-1">Diberikan kepada</p>
    <h2 class="fw-bold">{{ $user->name }}</h2>
    <p class="text-muted">NPM {{ $user->npm ?? '-' }}</p>
    <p class="mt-4 mb-1">yang telah menyelesaikan seluruh materi kelas</p>
    <h3>{{ $course->title }}</h3>
    <p class="mt-4 text-muted">Pengampu: {{ $course->instructor->name }} · {{ now()->translatedFormat('d F Y') }}</p>
    <button class="btn btn-brand mt-3 d-print-none" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
</div></div>
@endsection
