@extends('layouts.app')
@section('title', 'Input Barang Masuk')
@section('page-title', 'Input Barang Masuk')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('barang-masuk.index') }}">Barang Masuk</a></li>
<li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<form action="{{ route('barang-masuk.store') }}" method="POST" id="formBarangMasuk">
@csrf

<div class="row g-3">
    {{-- Header Transaksi --}}
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-file-text me-2 text-primary"></i>Informasi Transaksi</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">No. Transaksi</label>
                        <input type="text" class="form-control bg-light" value="{{ $noTransaksi }}" readonly>
                        <div class="form-text">Generate otomatis</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror"
                               value="{{ old('tanggal_masuk', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                        @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                {{ $sup->nama_supplier }}
                            </option>
                            @endforeach
                        </select>
                        @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Faktur</label>
                        <input type="text" name="no_faktur" class="form-control"
                               value="{{ old('no_faktur') }}" placeholder="Opsional">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"
                                  placeholder="Keterangan tambahan...">{{ old('keterangan') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary --}}
    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-receipt me-2 text-primary"></i>Ringkasan</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2" style="font-size:.83rem;">
                    <span class="text-muted">Jumlah Item</span>
                    <span id="summaryItems" class="fw-600" style="font-weight:600;">0</span>
                </div>
                <div class="d-flex justify-content-between mb-2" style="font-size:.83rem;">
                    <span class="text-muted">Total Qty</span>
                    <span id="summaryQty" class="fw-600" style="font-weight:600;">0</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-600" style="font-weight:600;">Total Harga</span>
                    <span id="summaryTotal" class="fw-700 text-primary" style="font-weight:700;">Rp 0</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Barang --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-ul me-2 text-primary"></i>Detail Barang</span>
                <button type="button" class="btn btn-sm btn-success" id="btnAddRow">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Baris
                </button>
            </div>
            <div class="card-body" id="detailContainer">
                {{-- Rows will be added here by JS --}}
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Simpan Transaksi
                </button>
                <a href="{{ route('barang-masuk.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</div>
</form>

{{-- Barang data for JS --}}
<script>
const barangData = @json($barangJson);


let rowIndex = 0;

function addRow() {
    const idx = rowIndex++;
    const container = document.getElementById('detailContainer');

    const barangOptions = barangData.map(b =>
        `<option value="${b.id}" data-harga="${b.harga_beli}" data-stok="${b.stok}" data-satuan="${b.satuan}">
            ${b.nama} (${b.kode}) — Stok: ${b.stok} ${b.satuan}
        </option>`
    ).join('');

    const row = document.createElement('div');
    row.className = 'detail-item-row';
    row.id = `row-${idx}`;
    row.innerHTML = `
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label" style="font-size:.78rem;">Barang <span class="text-danger">*</span></label>
                <select name="details[${idx}][barang_id]" class="form-select form-select-sm barang-select" required onchange="onBarangChange(this, ${idx})">
                    <option value="">-- Pilih Barang --</option>
                    ${barangOptions}
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.78rem;">Jumlah <span class="text-danger">*</span></label>
                <input type="number" name="details[${idx}][jumlah]" id="jumlah-${idx}"
                       class="form-control form-control-sm" min="1" value="1" required
                       onchange="recalcRow(${idx})">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.78rem;">Satuan</label>
                <input type="text" id="satuan-${idx}" class="form-control form-control-sm bg-light" readonly placeholder="-">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label" style="font-size:.78rem;">Harga Satuan <span class="text-danger">*</span></label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light" style="font-size:.75rem;">Rp</span>
                    <input type="number" name="details[${idx}][harga_satuan]" id="harga-${idx}"
                           class="form-control" min="0" value="0" required onchange="recalcRow(${idx})">
                </div>
            </div>
            <div class="col-12 col-md-1 text-end">
                <label class="form-label d-block" style="font-size:.78rem;">Subtotal</label>
                <div id="subtotal-${idx}" class="fw-500 text-primary" style="font-weight:500;font-size:.83rem;">Rp 0</div>
                <button type="button" class="btn-remove-item mt-1" onclick="removeRow(${idx})">
                    <i class="bi bi-x-circle"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(row);
    recalcAll();
}

function onBarangChange(select, idx) {
    const opt = select.options[select.selectedIndex];
    if (!opt.value) return;
    document.getElementById(`harga-${idx}`).value = opt.dataset.harga;
    document.getElementById(`satuan-${idx}`).value = opt.dataset.satuan;
    recalcRow(idx);
}

function recalcRow(idx) {
    const jumlah = parseFloat(document.querySelector(`[name="details[${idx}][jumlah]"]`)?.value) || 0;
    const harga  = parseFloat(document.querySelector(`[name="details[${idx}][harga_satuan]"]`)?.value) || 0;
    const sub    = jumlah * harga;
    const el = document.getElementById(`subtotal-${idx}`);
    if (el) el.textContent = 'Rp ' + sub.toLocaleString('id-ID');
    recalcAll();
}

function recalcAll() {
    let totalHarga = 0, totalQty = 0;
    const rows = document.querySelectorAll('.detail-item-row');
    rows.forEach((row, i) => {
        const id = row.id.replace('row-', '');
        const jumlah = parseFloat(document.querySelector(`[name="details[${id}][jumlah]"]`)?.value) || 0;
        const harga  = parseFloat(document.querySelector(`[name="details[${id}][harga_satuan]"]`)?.value) || 0;
        totalHarga += jumlah * harga;
        totalQty   += jumlah;
    });
    document.getElementById('summaryItems').textContent = rows.length;
    document.getElementById('summaryQty').textContent   = totalQty;
    document.getElementById('summaryTotal').textContent  = 'Rp ' + totalHarga.toLocaleString('id-ID');
}

function removeRow(idx) {
    const row = document.getElementById(`row-${idx}`);
    if (row) row.remove();
    recalcAll();
}

document.getElementById('btnAddRow').addEventListener('click', addRow);
// Auto add first row
addRow();
</script>
@endsection