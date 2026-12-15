<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') · Kelas Kita LMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arvo:wght@400;700&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* Gaya LMS berbasis Moodle: bilah navigasi biru, banner biru muda, kartu abu muda, judul berfont slab-serif. */
        :root {
            --brand: #0073a5;
            --brand-dark: #005b82;
            --banner: #009fe5;
            --surface: #f8f9fa;
            --line: #dee2e6;
            --bs-body-font-family: 'Open Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --bs-link-color: #0f6cbf;
            --bs-link-color-rgb: 15, 108, 191;
        }
        body { background: #fff; color: #212529; font-size: .95rem; line-height: 1.6; }
        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 { font-family: 'Arvo', Georgia, serif; font-weight: 700; color: #212529; }

        /* Bilah atas */
        .lms-nav { background: var(--brand); }
        .lms-nav .navbar-brand, .lms-nav .nav-link { font-family: 'Arvo', Georgia, serif; color: #fff; }
        .lms-nav .nav-link { padding: 1.2rem .9rem; font-size: 1rem; border-bottom: 3px solid transparent; }
        .lms-nav .nav-link:hover, .lms-nav .nav-link.active { color: #fff; border-bottom-color: #fff; }
        .lms-nav .icon-btn { color: #fff; font-size: 1.15rem; padding: .25rem .5rem; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; background: #e83e8c; color: #fff; font-weight: 700;
                  display: inline-flex; align-items: center; justify-content: center; border: 0; }

        /* Banner */
        .lms-banner { background: var(--banner); color: #fff; padding: 1.4rem 0; }
        .lms-banner .logo { width: 64px; height: 64px; border-radius: 50%; background: #fff; color: var(--brand);
                            display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; flex: none; }
        .lms-banner .title { font-family: 'Arvo', Georgia, serif; font-weight: 700; line-height: 1.2; text-transform: uppercase; letter-spacing: .02em; }

        /* Isi */
        .card { background: var(--surface); border: 1px solid var(--line); border-radius: .5rem; box-shadow: none; }
        .stat-number { font-family: 'Arvo', Georgia, serif; font-size: 2rem; font-weight: 700; color: var(--brand); }
        .table { --bs-table-bg: transparent; }
        .table thead th { font-family: 'Arvo', Georgia, serif; font-weight: 700; font-size: .85rem; color: #495057; }
        .form-label { font-weight: 600; font-size: .85rem; }
        .list-group-item { background: transparent; }
        .progress { height: .6rem; background: #dee2e6; }
        .progress-bar { background: var(--brand); }

        /* Tombol: huruf kapital berfont slab-serif seperti LMS kampus */
        .btn { font-family: 'Arvo', Georgia, serif; text-transform: uppercase; letter-spacing: .02em; font-size: .82rem; border-radius: .3rem; }
        .btn-sm { font-size: .72rem; }
        .btn-brand { background: var(--brand); border-color: var(--brand); color: #fff; }
        .btn-brand:hover, .btn-brand:focus { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }
        .btn-outline-primary { --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand); --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand); --bs-btn-active-bg: var(--brand); }

        /* Halaman kursus ala Moodle: sampul kartu, tab, bagian & aktivitas */
        .course-cover { height: 86px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 2.2rem;
                        background: linear-gradient(135deg, var(--brand), var(--banner)); border-radius: .5rem .5rem 0 0; }
        .course-tabs { border-bottom: 1px solid var(--line); }
        .course-tabs .nav-link { font-family: 'Arvo', Georgia, serif; color: #495057; border: 0; border-bottom: 3px solid transparent; padding: .7rem 1rem; }
        .course-tabs .nav-link.active { color: var(--brand); border-bottom-color: var(--brand); background: transparent; }
        .section-box { border: 1px solid var(--line); border-radius: .5rem; background: #fff; overflow: hidden; }
        .section-box > .section-title { background: #e9ecef; padding: .7rem 1rem; font-family: 'Arvo', Georgia, serif; font-weight: 700; margin: 0; font-size: 1.05rem; }
        .activity { display: flex; align-items: center; gap: .8rem; padding: .7rem 1rem; border-top: 1px solid var(--line); }
        .activity .ico { width: 38px; height: 38px; border-radius: .4rem; color: #fff; display: inline-flex; align-items: center; justify-content: center; flex: none; font-size: 1.1rem; }
        .ico-video { background: #5d63f6; } .ico-kuis { background: #eb66a2; } .ico-uts { background: #f7634d; }
        .ico-uas { background: #b34cf6; } .ico-tugas { background: #0f6cbf; } .ico-absen { background: #39a96b; }
        .pill { font-size: .72rem; font-weight: 600; padding: .15rem .55rem; border-radius: 1rem; }

        .lms-footer { border-top: 1px solid var(--line); color: #6c757d; font-size: .8rem; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg lms-nav p-0">
    <div class="container-fluid px-3 px-lg-4">
        <button class="navbar-toggler border-0 my-2" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <i class="bi bi-list text-white fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            @auth
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('courses.*', 'modules.*', 'attendance.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Kursusku</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('assignments.*') ? 'active' : '' }}" href="{{ route('assignments.index') }}">Tugas</a></li>
                @if (auth()->user()->isAdmin())
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Laporan</a></li>
                @endif
            </ul>
            <div class="d-flex align-items-center gap-2 py-2">
                <span class="icon-btn d-none d-lg-inline"><i class="bi bi-bell"></i></span>
                <span class="icon-btn d-none d-lg-inline"><i class="bi bi-chat-left"></i></span>
                <div class="dropdown">
                    <button class="avatar" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu pengguna">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <div class="small text-muted">{{ auth()->user()->isAdmin() ? 'Dosen (Admin)' : 'Mahasiswa' }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            @else
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Daftar</a></li>
            </ul>
            @endauth
        </div>
    </div>
</nav>

<header class="lms-banner">
    <div class="container-fluid px-3 px-lg-4 d-flex align-items-center gap-3">
        <span class="logo"><i class="bi bi-mortarboard-fill"></i></span>
        <div>
            <div class="title h4 mb-0 text-white">Kelas Kita LMS</div>
            <div class="small opacity-75">Learning Management System</div>
        </div>
    </div>
</header>

<main class="container-fluid px-3 px-lg-4 py-4">
    @hasSection('breadcrumb')
        <nav class="small mb-3 text-muted">@yield('breadcrumb')</nav>
    @endif

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    @yield('content')
</main>

<footer class="lms-footer py-3">
    <div class="container-fluid px-3 px-lg-4">Kelas Kita LMS · Proyek Tugas Besar Praktikum PBO × Laravel</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
