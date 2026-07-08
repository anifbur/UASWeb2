<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email ?? '') }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">No. HP</label>
        <input type="text" name="phone" class="form-control"
               value="{{ old('phone', $user->phone ?? '') }}" placeholder="08xxxxxxxxxx">
    </div>
    <div class="col-md-6">
        <label class="form-label">Role <span class="text-danger">*</span></label>
        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin"   {{ old('role', $user->role ?? '') === 'admin'   ? 'selected' : '' }}>Admin</option>
            <option value="petugas" {{ old('role', $user->role ?? '') === 'petugas' ? 'selected' : '' }}>Petugas</option>
        </select>
        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="address" class="form-control" rows="2"
                  placeholder="Alamat lengkap (opsional)">{{ old('address', $user->address ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">
            Password {{!! isset($isEdit) ? '<span class="text-muted">(kosongkan jika tidak diubah)</span>' : '<span class="text-danger">*</span>' !!}}
        </label>
        <div class="input-group">
            <input type="password" name="password" id="pwdInput"
                   class="form-control border-end-0 @error('password') is-invalid @enderror"
                   placeholder="Minimal 8 karakter" {{ isset($isEdit) ? '' : 'required' }}>
            <button type="button" class="input-group-text bg-white" onclick="togglePwd()">
                <i class="bi bi-eye" id="eyeIcon" style="font-size:.85rem;"></i>
            </button>
        </div>
        @error('password')<div class="text-danger mt-1" style="font-size:.8rem;">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control"
               placeholder="Ulangi password" {{ isset($isEdit) ? '' : 'required' }}>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                   {{ old('is_active', isset($user) ? $user->is_active : true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Akun Aktif</label>
        </div>
    </div>
</div>
<script>
function togglePwd() {
    const i = document.getElementById('pwdInput');
    const e = document.getElementById('eyeIcon');
    i.type = i.type === 'password' ? 'text' : 'password';
    e.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>