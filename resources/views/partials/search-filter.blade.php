{{--
    Partial: search-filter.blade.php
    Params:
    - $route: route name for action
    - $placeholder: search placeholder text
    - $extraFilters: optional slot for extra filter dropdowns
--}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ $route }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="{{ $placeholder ?? 'Cari...' }}"
                           value="{{ request('search') }}">
                </div>
            </div>
            {{ $extraFilters ?? '' }}
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if(request()->anyFilled(['search', 'status', 'kategori_id', 'supplier_id', 'stok_status', 'tanggal_dari', 'tanggal_sampai']))
                <a href="{{ $route }}" class="btn btn-sm btn-outline-secondary ms-1">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </a>
                @endif
            </div>
        </form>
    </div>
</div>