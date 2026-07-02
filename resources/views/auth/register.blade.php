@extends('layouts.guest')
@section('title', 'Daftar Akun')

@section('content')
<h6 class="fw-700 mb-1" style="font-weight:700;color:#1e293b;">Buat Akun Baru</h6>
<p class="text-muted mb-4" style="font-size:.83rem;">Isi formulir berikut untuk mendaftar</p>

@if($errors->any())
<div class="alert alert-danger py-2 mb-3" style="font-size:.83rem;">
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('register') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}"
               placeholder="Nama lengkap Anda" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}"
               placeholder="nama@email.com" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nomor HP <span class="text-muted">(opsional)</span></label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}"
               placeholder="08xxxxxxxxxx">
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control"
               placeholder="Minimal 8 karakter" required>
    </div>
    <div class="mb-4">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control"
               placeholder="Ulangi password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 fw-600" style="font-weight:600;">
        <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
    </button>
</form>

<hr class="my-4">
<p class="text-center text-muted mb-0" style="font-size:.83rem;">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="text-primary fw-500" style="font-weight:500;">Masuk di sini</a>
</p>
@endsection