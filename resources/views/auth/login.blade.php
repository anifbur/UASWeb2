@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<h6 class="fw-700 mb-1" style="font-weight:700;color:#1e293b;">Selamat Datang</h6>
<p class="text-muted mb-4" style="font-size:.83rem;">Masuk ke akun Anda untuk melanjutkan</p>

@if($errors->any())
<div class="alert alert-danger py-2 mb-3" style="font-size:.83rem;">
    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
</div>
@endif

<form action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0">
                <i class="bi bi-envelope text-muted" style="font-size:.85rem;"></i>
            </span>
            <input type="email" name="email" class="form-control border-start-0 ps-0"
                   value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0">
                <i class="bi bi-lock text-muted" style="font-size:.85rem;"></i>
            </span>
            <input type="password" name="password" id="passwordInput"
                   class="form-control border-start-0 ps-0 border-end-0"
                   placeholder="Masukkan password" required>
            <button type="button" class="input-group-text bg-light"
                    onclick="togglePwd()" style="cursor:pointer;">
                <i class="bi bi-eye" id="eyeIcon" style="font-size:.85rem;"></i>
            </button>
        </div>
    </div>
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" name="remember" id="remember">
            <label class="form-check-label" for="remember" style="font-size:.83rem;">Ingat saya</label>
        </div>
    </div>
    <button type="submit" class="btn btn-primary w-100 fw-600" style="font-weight:600;">
        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
    </button>
</form>

<hr class="my-4">
<p class="text-center text-muted mb-0" style="font-size:.83rem;">
    Belum punya akun?
    <a href="{{ route('register') }}" class="text-primary fw-500" style="font-weight:500;">Daftar di sini</a>
</p>

<script>
function togglePwd() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
@endsection