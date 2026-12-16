@extends('layouts.app')
@section('title', 'Absensi · '.$course->title)
@section('content')
@php($admin = auth()->user()->isAdmin())
<a href="{{ route('courses.show', $course) }}" class="small">&larr; {{ $course->title }}</a>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2 mb-3">
    <div><div class="small text-muted">{{ $course->code }}</div><h2 class="mb-0">Absensi · {{ $course->title }}</h2></div>
    <span class="badge rounded-pill px-3 py-2" style="background:#e8f0f8;color:#245b86">{{ $sessions->count() }} sesi</span>
</div>
@if (!$admin)
<h5 class="mb-3">Presensi saya</h5>
<div class="row g-3 mb-4">
    @foreach ([['Hadir','hadir','#198754'],['Izin','izin','#68778a'],['Sakit','sakit','#68778a'],['Alpa','alpa','#68778a']] as [$label,$key,$color])
    <div class="col-6 col-lg-3"><div class="card"><div class="card-body py-3"><div class="small text-muted">{{ $label }}</div><div class="fs-3 fw-bold" style="color:{{ $color }}">{{ $summary[$key] }}</div></div></div></div>
    @endforeach
</div>
<div class="card mb-4"><div class="card-body"><div class="d-flex justify-content-between"><strong>Kehadiran</strong><strong style="color:#245b86">{{ $summary['percent'] }}%</strong></div><div class="progress mt-2" style="height:9px"><div class="progress-bar" style="width:{{ $summary['percent'] }}%;background:#3b82b7"></div></div></div></div>
@else
<div class="card mb-4"><div class="card-body"><h5 class="mb-3">Rekap kehadiran</h5><h6 class="mb-3">Buat sesi absensi</h6>
    <form method="POST" action="{{ route('attendance.store', $course) }}" class="row g-2">@csrf
        <div class="col-md-2"><label class="form-label">Pertemuan</label><input type="number" min="1" name="meeting_number" class="form-control" required></div>
        <div class="col-md-5"><label class="form-label">Topik</label><input name="title" class="form-control" maxlength="255" required></div>
        <div class="col-md-2"><label class="form-label">Tanggal</label><input type="date" name="meeting_date" class="form-control" required></div>
        <div class="col-md-2"><label class="form-label">Durasi (menit)</label><input type="number" name="duration_minutes" min="1" max="180" value="5" class="form-control" required></div>
        <div class="col-md-1 d-flex align-items-end"><button class="btn btn-brand w-100">Buat</button></div>
    </form>
</div></div>
@endif
<div class="card"><div class="card-body"><h5 class="mb-3">Daftar pertemuan</h5>
    @forelse ($sessions as $session)
    @php($myAttendance = $session->attendances->firstWhere('user_id', auth()->id()))
    <div class="border rounded-3 p-3 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div><div class="small text-muted">Pertemuan {{ $session->meeting_number }} · {{ $session->meeting_date->format('d M Y') }} · {{ $session->duration_minutes }} menit</div><strong>{{ $session->title }}</strong></div>
            <span class="badge {{ $session->window_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $session->window_active ? 'Dibuka' : 'Ditutup' }}</span>
        </div>
        @if ($admin)
            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                <span class="small text-muted">{{ $session->attendances->where('status','hadir')->count() }} mahasiswa hadir</span>
                <div class="d-flex gap-2">
                    <form method="POST" action="{{ route('attendance.toggle', [$course, $session]) }}">@csrf<button class="btn btn-sm btn-outline-primary">{{ $session->window_active ? 'Tutup absensi' : 'Buka / mulai timer' }}</button></form>
                    <form method="POST" action="{{ route('attendance.destroy', [$course, $session]) }}" onsubmit="return confirm('Hapus sesi absensi ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-secondary">Hapus</button></form>
                </div>
            </div>
            @if ($session->attendances->isNotEmpty())<div class="table-responsive mt-3"><table class="table table-sm mb-0"><thead><tr><th>Mahasiswa</th><th>Status</th><th>Waktu</th></tr></thead><tbody>
                @foreach ($session->attendances as $attendance)<tr><td>{{ $attendance->user->name }}</td><td><span class="badge text-bg-success">{{ ucfirst($attendance->status) }}</span></td><td>{{ $attendance->recorded_at?->format('H:i') }}</td></tr>@endforeach
            </tbody></table></div>@endif
        @else
            <div class="mt-3">@if ($myAttendance)<span class="badge text-bg-success">Hadir tercatat · {{ $myAttendance->recorded_at?->format('d M Y H:i') }}</span>
                @elseif ($session->window_active)<div class="d-flex align-items-center gap-3"><form method="POST" action="{{ route('attendance.present', [$course, $session]) }}">@csrf<button class="btn btn-sm btn-success">Hadir</button></form><span class="small text-muted">Sisa waktu: <strong class="attendance-countdown" data-seconds="{{ $session->remaining_seconds }}"></strong></span></div>
                @else<span class="small text-muted">Absensi belum dibuka atau sudah ditutup.</span>@endif</div>
        @endif
    </div>
    @empty <p class="text-muted mb-0">Belum ada sesi absensi untuk mata kuliah ini.</p> @endforelse
</div></div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.attendance-countdown').forEach((el) => {
    let seconds = Number(el.dataset.seconds || 0);
    const tick = () => {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        el.textContent = `${mins}:${String(secs).padStart(2, '0')}`;
        if (seconds <= 0) { window.location.reload(); return; }
        seconds -= 1;
        window.setTimeout(tick, 1000);
    };
    tick();
});
</script>
@endpush
