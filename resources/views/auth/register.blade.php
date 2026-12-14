@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card"><div class="card-body p-4">
            <h4 class="mb-3">Daftar Akun Mahasiswa</h4>
            <form method="POST" action="{{ route('register') }}">@csrf
                <div class="mb-3"><label class="form-label">Nama lengkap</label><input name="name" value="{{ old('name') }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">NPM</label><input name="npm" value="{{ old('npm') }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Ulangi password</label><input type="password" name="password_confirmation" class="form-control" required></div>
                </div>
                <button class="btn btn-brand w-100">Daftar</button>
            </form>
            <p class="mt-3 mb-0 small">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </div></div>
    </div>
</div>
@endsection
