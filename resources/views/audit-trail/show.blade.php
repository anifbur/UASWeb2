@extends('layouts.app')
@section('title', 'Detail Aktivitas')
@section('page-title', 'Detail Aktivitas')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-2 text-primary"></i>Detail Log Aktivitas
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-4">
                    <tr>
                        <td class="text-muted" style="width:30%;font-size:.83rem;">Waktu</td>
                        <td style="font-size:.83rem;">{{ $activity->created_at->format('d F Y, H:i:s') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.83rem;">User</td>
                        <td style="font-size:.83rem;">{{ $activity->causer->name ?? 'System' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.83rem;">Modul</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ ucfirst(str_replace('_', ' ', $activity->log_name)) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.83rem;">Event</td>
                        <td>
                            @php
                                $c = ['created' => 'success', 'updated' => 'warning', 'deleted' => 'danger'][$activity->event] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $c }}-subtle text-{{ $c }}">
                                {{ ucfirst($activity->event ?? '-') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted" style="font-size:.83rem;">Deskripsi</td>
                        <td style="font-size:.83rem;">{{ $activity->description }}</td>
                    </tr>
                </table>

                {{-- ✅ Gunakan properties bukan changes() --}}
                @php
                    $old = collect($activity->properties->get('old', []));
                    $new = collect($activity->properties->get('attributes', []));
                @endphp

                @if($new->isNotEmpty())
                <h6 class="fw-600 mb-3" style="font-weight:600;font-size:.9rem;">Perubahan Data</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th style="font-size:.78rem;">Field</th>
                                <th style="font-size:.78rem;">Sebelum</th>
                                <th style="font-size:.78rem;">Sesudah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($new as $field => $value)
                            <tr>
                                <td style="font-size:.8rem;font-weight:500;">
                                    {{ ucfirst(str_replace('_', ' ', $field)) }}
                                </td>
                                <td style="font-size:.8rem;" class="text-danger">
                                    {{ $old[$field] ?? '-' }}
                                </td>
                                <td style="font-size:.8rem;" class="text-success">
                                    {{ $value ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                {{-- Tampilkan properties mentah jika event bukan updated (created/deleted) --}}
                @if($new->isEmpty() && $activity->properties->isNotEmpty())
                <h6 class="fw-600 mb-3" style="font-weight:600;font-size:.9rem;">Data</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th style="font-size:.78rem;">Field</th>
                                <th style="font-size:.78rem;">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activity->properties as $key => $value)
                            <tr>
                                <td style="font-size:.8rem;font-weight:500;">
                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                </td>
                                <td style="font-size:.8rem;">
                                    {{ is_array($value) ? json_encode($value) : ($value ?? '-') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <a href="{{ route('audit-trail.index') }}" class="btn btn-sm btn-outline-secondary mt-3">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection