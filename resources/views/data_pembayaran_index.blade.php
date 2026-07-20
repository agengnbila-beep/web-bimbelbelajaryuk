@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Data Pembayaran Bimbel</h1>
                <div class="text-muted small">Riwayat pembayaran yang masuk dan status prosesnya.</div>
            </div>

            @php
                $total = method_exists($pembayarans, 'total') ? $pembayarans->total() : $pembayarans->count();
            @endphp
            <span class="badge badge-primary px-3 py-2">Total: {{ $total }}</span>
        </div>

        {{-- CARD --}}
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex gap-2">
                        <input type="text" id="paySearch" class="form-control form-control-sm"
                            placeholder="Cari siswa / kategori / metode / nominal">
                        <select id="payStatus" class="form-control form-control-sm" style="width:150px">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="diterima">Diterima</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 custom-table" id="payTable">
                        <thead>
                            <tr class="text-center">
                                <th style="width:60px">No</th>
                                <th class="text-start">Nama Siswa</th>
                                <th>Kategori</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th style="width:100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembayarans as $i => $pay)
                                @php
                                    $k = $pay->pendaftaran->kategori ?? null;
                                    $namaKategori = $k ? $k->nama ?? ($k->nama_kategori ?? $k->kategori_program) : '-';

                                    $status = strtolower($pay->status ?? 'pending');

                                    $badgeClass = match ($status) {
                                        'diterima' => 'badge-success',
                                        'ditolak' => 'badge-danger',
                                        default => 'badge-warning',
                                    };

                                    $label = ucfirst($status);
                                @endphp
                                <tr data-status="{{ $status }}">
                                    <td>{{ $pembayarans->firstItem() + $loop->index }}</td>
                                    <td class="fw-semibold">{{ $pay->pendaftaran->nama_lengkap ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-light border">
                                            {{ $namaKategori }}
                                        </span>
                                    </td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $pay->metode_pembayaran ?? '-')) }}</td>
                                    <td class="fw-semibold">
                                        Rp {{ number_format($pay->jumlah_bayar ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="text-muted">
                                        {{ $pay->created_at->format('d M Y H:i') }}
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.data-pembayaran.show', $pay) }}"
                                            class="btn btn-sm btn-primary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Belum ada data pembayaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if (method_exists($pembayarans, 'links'))
                    <div class="mt-3 d-flex justify-content-end">
                        {{ $pembayarans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* === TABEL STYLE SAMA DENGAN DATA SISWA === */
        .custom-table thead th {
            background: #f1f3f9;
            font-weight: 700;
            color: #4e5d78;
            border-bottom: 1px solid #e3e6f0;
            white-space: nowrap;
        }

        .custom-table tbody tr:nth-child(odd) {
            background-color: #f8f9fa;
        }

        .custom-table tbody tr:hover {
            background-color: #eef1ff;
        }

        .custom-table td,
        .custom-table th {
            vertical-align: middle;
        }

        .badge {
            font-size: .72rem;
            padding: 4px 10px;
            border-radius: 12px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.getElementById('paySearch');
            const filter = document.getElementById('payStatus');
            const rows = document.querySelectorAll('#payTable tbody tr');

            function apply() {
                const q = (search.value || '').toLowerCase();
                const st = (filter.value || '').toLowerCase();

                rows.forEach(r => {
                    const text = r.innerText.toLowerCase();
                    const rs = r.getAttribute('data-status') || '';
                    r.style.display = (text.includes(q) && (!st || rs === st)) ? '' : 'none';
                });
            }

            search.addEventListener('keyup', apply);
            filter.addEventListener('change', apply);
        });
    </script>
@endpush
