{{-- Shared form fields for Kategori create/edit --}}
<div class="mb-3">
    <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
    <input type="text" name="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror"
           value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
           placeholder="Contoh: Elektronik, Alat Tulis, dll." required>
    @error('nama_kategori')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kode Kategori</label>
    <input type="text" name="kode_kategori" class="form-control @error('kode_kategori') is-invalid @enderror"
           value="{{ old('kode_kategori', $kategori->kode_kategori ?? '') }}"
           placeholder="Otomatis jika dikosongkan" style="text-transform:uppercase;">
    <div class="form-text">Akan digenerate otomatis jika dikosongkan.</div>
    @error('kode_kategori')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror"
              rows="3" placeholder="Deskripsi kategori (opsional)">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
               {{ old('is_active', isset($kategori) ? $kategori->is_active : true) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">Aktif</label>
    </div>
</div>