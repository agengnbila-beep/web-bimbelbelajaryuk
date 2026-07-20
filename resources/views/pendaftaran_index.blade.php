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

        /* table (SAMA PERSIS DENGAN PEMBAYARAN) */
        #regTable thead th {
            background: #f8f9fc;
            border-bottom: 1px solid #e3e6f0 !important;
            font-weight: 800;
            color: #4e73df;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            white-space: nowrap;
        }

        #regTable {
            border: 1px solid #e3e6f0;
            border-collapse: separate;
            border-spacing: 0;
        }

        #regTable th,
        #regTable td {
            border-right: 1px solid #e3e6f0;
            border-bottom: 1px solid #e3e6f0;
            vertical-align: middle !important;
        }

        #regTable th:last-child,
        #regTable td:last-child {
            border-right: 0;
        }

        #regTable tbody tr:hover td {
            background: #f9fafc;
        }

        /* status chip (diterima/ditolak/pending) */
        .reg-status {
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

        .reg-status::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .reg-status.pending {
            background: #fff6db;
            color: #b07a00;
            border-color: #ffe3a3;
        }

        .reg-status.pending::before {
            background: #f6c23e;
        }

        .reg-status.diterima {
            background: #e7f9ee;
            color: #1cc88a;
            border-color: #bfead0;
        }

        .reg-status.diterima::before {
            background: #1cc88a;
        }

        .reg-status.ditolak {
            background: #fde8e8;
            color: #e74a3b;
            border-color: #f8c7c7;
        }

        .reg-status.ditolak::before {
            background: #e74a3b;
        }

        .btn-round {
            border-radius: 10px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-3">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 page-title">Konfirmasi Pendaftaran</h1>
                <div class="subtle">Daftar calon siswa yang menunggu proses persetujuan, penolakan, atau pengecekan ulang.
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0" style="border-radius:14px;">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="font-weight-bold text-primary">
                        <i class="fas fa-list mr-1"></i> List Pendaftaran
                    </div>

                    {{-- Filter (biar sama seperti pembayaran) --}}
                    <div class="filter-bar d-flex flex-wrap gap-2">
                        <input type="text" id="regSearch" class="form-control form-control-sm"
                            placeholder="Cari nama / sekolah / kelas / no hp...">
                        <select id="regStatusFilter" class="custom-select custom-select-sm" style="width:160px;">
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
                    <table class="table table-hover mb-0" id="regTable">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Lengkap Siswa</th>
                                <th>Tempat / Tanggal Lahir</th>
                                <th style="width: 90px;">Kelas</th>
                                <th>Asal Sekolah</th>
                                <th style="width: 140px;">No HP</th>
                                <th style="width: 140px;">Status</th>
                                <th style="width: 160px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pendaftarans as $pendaftaran)
                                @php
                                    $st = strtolower($pendaftaran->status ?? 'pending');

                                    $label = match ($st) {
                                        'diterima' => 'Diterima',
                                        'ditolak' => 'Ditolak',
                                        default => 'Pending',
                                    };
                                @endphp

                                <tr data-status="{{ $st }}">
                                    <td>{{ $pendaftarans->firstItem() + $loop->index }}</td>

                                    <td class="font-weight-bold text-gray-800">{{ $pendaftaran->nama_lengkap }}</td>

                                    <td>{{ $pendaftaran->ttl }}</td>

                                    <td>
                                        <span class="badge badge-light border">
                                            {{ $pendaftaran->kelas }}
                                        </span>
                                    </td>

                                    <td>{{ $pendaftaran->asal_sekolah }}</td>

                                    <td>{{ $pendaftaran->no_hp }}</td>

                                    <td>
                                        <span class="reg-status {{ $st }}">{{ $label }}</span>
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.konfirmasi-pendaftaran.show', $pendaftaran->id) }}"
                                            class="btn btn-sm btn-primary btn-round">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <div class="font-weight-bold">Belum ada pendaftaran.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($pendaftarans, 'links'))
                    <div class="mt-3">
                        {{ $pendaftarans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.getElementById('regSearch');
            const filter = document.getElementById('regStatusFilter');
            const rows = document.querySelectorAll('#regTable tbody tr');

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
