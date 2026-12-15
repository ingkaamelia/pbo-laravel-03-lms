{{-- Tab navigasi kursus ala Moodle. Variabel: $course, $active ('kursus'|'presensi') --}}
<ul class="nav course-tabs mb-4">
    <li class="nav-item"><a class="nav-link {{ $active === 'kursus' ? 'active' : '' }}" href="{{ route('courses.show', $course) }}">Kursus</a></li>
    <li class="nav-item"><a class="nav-link {{ $active === 'presensi' ? 'active' : '' }}" href="{{ route('attendance.index', $course) }}">Presensi</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('assignments.index', ['course_id' => $course->id]) }}">Tugas</a></li>
    @if (auth()->user()->isAdmin())
        <li class="nav-item"><a class="nav-link" href="{{ route('reports.show', $course) }}">Nilai</a></li>
    @endif
</ul>
