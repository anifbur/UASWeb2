@extends('layouts.app')
@section('title', 'Input Barang Keluar')
@section('page-title', 'Input Barang Keluar')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
<li class="breadcrumb-item"><a href="{{ route('barang-keluar.index') }}">Barang Keluar</a></li>
<li class="breadcrumb-item active">Tambah</li>
@endsection

@section('content')
<form action="{{ route('barang-keluar.store') }}" method="POST" id="formBarangKeluar">
@csrf

<div class="row g-3">
    {{-- Header --}}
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
                        <label class="form-label">Tanggal Keluar <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_keluar"
                               class="form-control @error('tanggal_keluar') is-invalid @enderror"
                               value="{{ old('tanggal_keluar', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}" required>
                        @error('tanggal_keluar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penerima</label>
                        <input type="text" name="penerima" class="form-control"
                               value="{{ old('penerima') }}" placeholder="Nama penerima">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Departemen / Divisi</label>
                        <input type="text" name="departemen" class="form-control"
                               value="{{ old('departemen') }}" placeholder="Nama departemen">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keperluan</label>
                        <input type="text" name="keperluan" class="form-control"
                               value="{{ old('keperluan') }}" placeholder="Tujuan / keperluan pengambilan barang">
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
                    <span class="fw-600" style="font-weight:600;">Total Nilai</span>
                    <span id="summaryTotal" class="fw-700 text-primary" style="font-weight:700;">Rp 0</span>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="font-size:.83rem;"><i class="bi bi-info-circle me-1 text-warning"></i>Info Stok</div>
            <div class="card-body p-2" id="stokInfo">
                <p class="text-muted mb-0" style="font-size:.78rem;">Pilih barang untuk melihat info stok.</p>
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
            <div class="card-body" id="detailContainer"></div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Simpan Transaksi
                </button>
                <a href="{{ route('barang-keluar.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</div>
</form>

@push('scripts')
<script>

    const barangData = @json($barangJson);

let rowIndex = 0;

function addRow() {
    const idx = rowIndex++;
    const container = document.getElementById('detailContainer');

    const opts = barangData.map(b =>
        `<option value="${b.id}" data-harga="${b.harga}" data-stok="${b.stok}" data-satuan="${b.satuan}" data-nama="${b.nama}">
            ${b.nama} (${b.kode}) — Stok: ${b.stok} ${b.satuan}
        </option>`
    ).join('');

    const row = document.createElement('div');
    row.className = 'detail-item-row';
    row.id = `row-${idx}`;
    row.innerHTML = `
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label" style="font-size:.78rem;">Barang <span class="text-danger">*</span></label>
                <select name="details[${idx}][barang_id]" class="form-select form-select-sm" required onchange="onBarangChange(this,${idx})">
                    <option value="">-- Pilih Barang --</option>
                    ${opts}
                </select>
            </div>
            <div class="col-4 col-md-2">
                <label class="form-label" style="font-size:.78rem;">Jumlah <span class="text-danger">*</span></label>
                <input type="number" name="details[${idx}][jumlah]" id="jumlah-${idx}"
                       class="form-control form-control-sm" min="1" value="1" required
                       onchange="validateAndRecalc(${idx})">
                <div id="stokWarn-${idx}" class="text-danger" style="font-size:.72rem;display:none;">
                    Melebihi stok!
                </div>
            </div>
            <div class="col-4 col-md-2">
                <label class="form-label" style="font-size:.78rem;">Satuan</label>
                <input type="text" id="satuan-${idx}" class="form-control form-control-sm bg-light" readonly>
            </div>
            <div class="col-4 col-md-2">
                <label class="form-label" style="font-size:.78rem;">Harga Jual</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light" style="font-size:.72rem;">Rp</span>
                    <input type="text" id="hargaDisplay-${idx}" class="form-control bg-light" readonly>
                    <input type="hidden" name="details[${idx}][harga_jual]" id="harga-${idx}" value="0">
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
    document.getElementById(`harga-${idx}`).value        = opt.dataset.harga;
    document.getElementById(`hargaDisplay-${idx}`).value = Number(opt.dataset.harga).toLocaleString('id-ID');
    document.getElementById(`satuan-${idx}`).value       = opt.dataset.satuan;
    document.getElementById(`jumlah-${idx}`).max         = opt.dataset.stok;
    validateAndRecalc(idx);
    updateStokInfo();
}

function validateAndRecalc(idx) {
    const jumlahEl = document.getElementById(`jumlah-${idx}`);
    const warnEl   = document.getElementById(`stokWarn-${idx}`);
    const maxStok  = parseInt(jumlahEl.max) || 99999;
    const jumlah   = parseInt(jumlahEl.value) || 0;

    if (jumlah > maxStok) {
        warnEl.style.display = 'block';
        jumlahEl.classList.add('is-invalid');
    } else {
        warnEl.style.display = 'none';
        jumlahEl.classList.remove('is-invalid');
    }

    const harga   = parseFloat(document.getElementById(`harga-${idx}`)?.value) || 0;
    const subtotal = jumlah * harga;
    const el = document.getElementById(`subtotal-${idx}`);
    if (el) el.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    recalcAll();
}

function recalcAll() {
    let totalHarga = 0, totalQty = 0;
    const rows = document.querySelectorAll('.detail-item-row');
    rows.forEach(row => {
        const id = row.id.replace('row-', '');
        const j = parseFloat(document.querySelector(`[name="details[${id}][jumlah]"]`)?.value) || 0;
        const h = parseFloat(document.getElementById(`harga-${id}`)?.value) || 0;
        totalHarga += j * h;
        totalQty   += j;
    });
    document.getElementById('summaryItems').textContent = rows.length;
    document.getElementById('summaryQty').textContent   = totalQty;
    document.getElementById('summaryTotal').textContent  = 'Rp ' + totalHarga.toLocaleString('id-ID');
}

function updateStokInfo() {
    const rows = document.querySelectorAll('.detail-item-row');
    let html = '';
    rows.forEach(row => {
        const id  = row.id.replace('row-', '');
        const sel = document.querySelector(`[name="details[${id}][barang_id]"]`);
        if (!sel?.value) return;
        const opt = sel.options[sel.selectedIndex];
        const stok = parseInt(opt.dataset.stok);
        const color = stok === 0 ? 'danger' : stok <= 5 ? 'warning' : 'success';
        html += `<div class="d-flex justify-content-between mb-1" style="font-size:.75rem;">
            <span class="text-truncate me-2">${opt.dataset.nama}</span>
            <span class="badge bg-${color}-subtle text-${color}">${stok} ${opt.dataset.satuan}</span>
        </div>`;
    });
    document.getElementById('stokInfo').innerHTML = html || '<p class="text-muted mb-0" style="font-size:.78rem;">Pilih barang untuk melihat stok.</p>';
}

function removeRow(idx) {
    document.getElementById(`row-${idx}`)?.remove();
    recalcAll();
    updateStokInfo();
}

document.getElementById('btnAddRow').addEventListener('click', addRow);
addRow(); // auto add 1 baris
</script>
@endpush
@endsection