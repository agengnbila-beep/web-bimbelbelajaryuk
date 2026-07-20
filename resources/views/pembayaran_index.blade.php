@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@push('styles')
    <style>
        .page-title {
            font-weight: 800;
            letter-spacing: -.3px
        }

        .subtle {
            color: #858796
        }

        /* filter */
        .filter-bar .form-control,
        .filter-bar .custom-select {
            border-radius: 10px;
        }

        /* table */
        #payTable thead th {
            background: #f8f9fc;
            border-bottom: 1px solid #e3e6f0 !important;
            font-weight: 800;
            color: #4e73df;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            white-space: nowrap;
        }

        #payTable {
            border: 1px solid #e3e6f0;
            border-collapse: separate;
            border-spacing: 0;
        }

        #payTable th,
        #payTable td {
            border-right: 1px solid #e3e6f0;
            border-bottom: 1px solid #e3e6f0;
            vertical-align: middle !important;
        }

        #payTable th:last-child,
        #payTable td:last-child {
            border-right: 0;
        }

        #payTable tbody tr:hover td {
            background: #f9fafc;
        }

        /* status chip */
        .pay-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 800;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .pay-status::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .pay-status.pending {
            background: #fff6db;
            color: #b07a00;
            border-color: #ffe3a3;
        }

        .pay-status.pending::before {
            background: #f6c23e
        }

        .pay-status.diterima {
            background: #e7f9ee;
            color: #1cc88a;
            border-color: #bfead0;
        }

        .pay-status.diterima::before {
            background: #1cc88a
        }

        .pay-status.ditolak {
            background: #fde8e8;
            color: #e74a3b;
            border-color: #f8c7c7;
        }

        .pay-status.ditolak::before {
            background: #e74a3b
        }

        .btn-round {
            border-radius: 10px
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-3">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 page-title">Konfirmasi Pembayaran</h1>
                <div class="subtle">Daftar pembayaran yang perlu diverifikasi atau sudah diproses.</div>
            </div>
        </div>

        <div class="card shadow-sm border-0" style="border-radius:14px;">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="font-weight-bold text-primary">
                        <i class="fas fa-list mr-1"></i> Riwayat Pembayaran
                    </div>

                    <div class="filter-bar d-flex flex-wrap gap-2">
                        <input type="text" id="paySearch" class="form-control form-control-sm"
                            placeholder="Cari nama / email / metode...">
                        <select id="statusFilter" class="custom-select custom-select-sm" style="width:160px;">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="diterima">Diterima</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="payTable">
                        <thead>
                            <tr>
                                <th style="width:60px">No</th>
                                <th>Siswa</th>
                                <th>Program</th>
                                <th>Metode</th>
                                <th>Jumlah</th>
                                <th style="width:140px">Status</th>
                                <th style="width:170px">Tanggal</th>
                                <th class="text-center" style="width:160px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembayarans as $pembayaran)
                                @php
                                    $status = strtolower($pembayaran->status ?? 'pending');

                                    $label = match ($status) {
                                        'diterima' => 'Diterima',
                                        'ditolak' => 'Ditolak',
                                        default => 'Pending',
                                    };
                                @endphp

                                <tr data-status="{{ $status }}">
                                    <td>{{ $pembayarans->firstItem() + $loop->index }}</td>
                                    <td>
                                        <div class="font-weight-bold text-gray-800">
                                            {{ optional($pembayaran->user)->name ?? '-' }}
                                        </div>
                                        <div class="small text-muted">
                                            {{ optional($pembayaran->user)->email ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge badge-light border">
                                            {{ optional(optional($pembayaran->pendaftaran)->kategori)->nama ??
                                                (optional(optional($pembayaran->pendaftaran)->kategori)->nama_kategori ?? '-') }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $pembayaran->metode_pembayaran ?? '-')) }}
                                    </td>

                                    <td class="font-weight-bold">
                                        Rp {{ number_format($pembayaran->jumlah_bayar ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="pay-status {{ $status }}">{{ $label }}</span>
                                    </td>

                                    <td class="text-muted">
                                        {{ $pembayaran->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.pembayaran.show', $pembayaran->id) }}"
                                            class="btn btn-sm btn-primary btn-round">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <div class="font-weight-bold">Belum ada data pembayaran.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($pembayarans, 'links'))
                    <div class="mt-3">
                        {{ $pembayarans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.getElementById('paySearch');
            const filter = document.getElementById('statusFilter');
            const rows = document.querySelectorAll('#payTable tbody tr');

            function apply() {
                const q = (search.value || '').toLowerCase();
                const st = (filter.value || '').toLowerCase();

                rows.forEach(r => {
                    const text = r.innerText.toLowerCase();
                    const rowStatus = (r.getAttribute('data-status') || '').toLowerCase();
                    r.style.display = (text.includes(q) && (!st || rowStatus === st)) ? '' : 'none';
                });
            }

            search.addEventListener('keyup', apply);
            filter.addEventListener('change', apply);
        });
    </script>
@endpush
