{{-- _form.blade.php for Supplier --}}
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Nama Supplier <span class="text-danger">*</span></label>
        <input type="text" name="nama_supplier" class="form-control @error('nama_supplier') is-invalid @enderror"
               value="{{ old('nama_supplier', $supplier->nama_supplier ?? '') }}" required>
        @error('nama_supplier')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kode Supplier</label>
        <input type="text" name="kode_supplier" class="form-control @error('kode_supplier') is-invalid @enderror"
               value="{{ old('kode_supplier', $supplier->kode_supplier ?? '') }}"
               placeholder="Otomatis" style="text-transform:uppercase;">
        @error('kode_supplier')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Nomor HP / Telepon <span class="text-danger">*</span></label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $supplier->phone ?? '') }}" required>
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $supplier->email ?? '') }}">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Kontak Person</label>
        <input type="text" name="kontak_person" class="form-control"
               value="{{ old('kontak_person', $supplier->kontak_person ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Kota</label>
        <input type="text" name="kota" class="form-control"
               value="{{ old('kota', $supplier->kota ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $supplier->alamat ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                   {{ old('is_active', isset($supplier) ? $supplier->is_active : true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Aktif</label>
        </div>
    </div>
</div>