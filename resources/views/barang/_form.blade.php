<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror"
               value="{{ old('nama_barang', $barang->nama_barang ?? '') }}" required>
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kode Barang</label>
        <input type="text" name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror"
               value="{{ old('kode_barang', $barang->kode_barang ?? '') }}"
               placeholder="Otomatis" style="text-transform:uppercase;">
        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Kategori <span class="text-danger">*</span></label>
        <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategoris as $kat)
            <option value="{{ $kat->id }}"
                {{ old('kategori_id', $barang->kategori_id ?? '') == $kat->id ? 'selected' : '' }}>
                {{ $kat->nama_kategori }}
            </option>
            @endforeach
        </select>
        @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Satuan <span class="text-danger">*</span></label>
        <select name="satuan" class="form-select @error('satuan') is-invalid @enderror" required>
            <option value="">-- Pilih Satuan --</option>
            @foreach(['pcs','unit','buah','set','box','karton','kg','gram','liter','ml','meter','roll','lembar','rim','lusin'] as $sat)
            <option value="{{ $sat }}" {{ old('satuan', $barang->satuan ?? '') === $sat ? 'selected' : '' }}>
                {{ strtoupper($sat) }}
            </option>
            @endforeach
        </select>
        @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Stok Awal</label>
        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
               value="{{ old('stok', $barang->stok ?? 0) }}" min="0" {{ isset($barang) ? 'readonly' : '' }}>
        @if(isset($barang))
        <div class="form-text text-warning">Stok diubah melalui transaksi masuk/keluar.</div>
        @endif
        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Stok Minimum <span class="text-danger">*</span></label>
        <input type="number" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror"
               value="{{ old('stok_minimum', $barang->stok_minimum ?? 0) }}" min="0" required>
        @error('stok_minimum')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Lokasi Rak</label>
        <input type="text" name="lokasi_rak" class="form-control"
               value="{{ old('lokasi_rak', $barang->lokasi_rak ?? '') }}" placeholder="A1, B2, dll.">
    </div>

    <div class="col-md-6">
        <label class="form-label">Harga Beli <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text bg-light" style="font-size:.83rem;">Rp</span>
            <input type="number" name="harga_beli" class="form-control @error('harga_beli') is-invalid @enderror"
                   value="{{ old('harga_beli', $barang->harga_beli ?? 0) }}" min="0" required>
        </div>
        @error('harga_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga Jual <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text bg-light" style="font-size:.83rem;">Rp</span>
            <input type="number" name="harga_jual" class="form-control @error('harga_jual') is-invalid @enderror"
                   value="{{ old('harga_jual', $barang->harga_jual ?? 0) }}" min="0" required>
        </div>
        @error('harga_jual')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="2"
                  placeholder="Deskripsi barang...">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Supplier (bisa pilih banyak)</label>
        <select name="supplier_ids[]" class="form-select" multiple style="height:100px;">
            @foreach($suppliers as $sup)
            <option value="{{ $sup->id }}"
                {{ in_array($sup->id, old('supplier_ids', $selectedSuppliers ?? [])) ? 'selected' : '' }}>
                {{ $sup->nama_supplier }} ({{ $sup->kode_supplier }})
            </option>
            @endforeach
        </select>
        <div class="form-text">Tahan Ctrl/Cmd untuk memilih lebih dari satu.</div>
    </div>

    <div class="col-12">
        <label class="form-label">Foto Barang</label>
        @if(isset($barang) && $barang->foto)
        <div class="mb-2">
            <img src="{{ $barang->foto_url }}" alt="Foto" style="height:80px;border-radius:6px;border:1px solid #e2e8f0;">
        </div>
        @endif
        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror"
               accept="image/jpg,image/jpeg,image/png,image/webp">
        <div class="form-text">Maks. 2MB. Format: JPG, PNG, WEBP.</div>
        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                   {{ old('is_active', isset($barang) ? $barang->is_active : true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Aktif</label>
        </div>
    </div>
</div>