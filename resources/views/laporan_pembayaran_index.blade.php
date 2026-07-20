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

        .filter-card {
            border-radius: 14px;
        }

        .filter-card .form-control,
        .filter-card .custom-select {
            border-radius: 10px;
        }

        .btn-round {
            border-radius: 10px;
        }

        .table-wrap {
            border: 1px solid #e3e6f0;
            overflow: hidden;
        }

        .table thead th {
            background: #f8f9fc;
            border-bottom: 1px solid #e3e6f0 !important;
            font-weight: 800;
            color: #4e73df;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            white-space: nowrap;
        }

        .table td,
        .table th {
            vertical-align: middle !important;
        }

        .badge-status {
            padding: .45rem .75rem;
            border-radius: 999px;
            font-weight: 800;
            font-size: .75rem;
        }

        @media (max-width: 768px) {
            .filter-actions {
                justify-content: flex-start !important;
            }
        }

        .d-flex.gap-2>* {
            margin-left: .5rem;
        }

        .d-flex.gap-2>*:first-child {
            margin-left: 0;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">

        {{-- Judul --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h1 class="h3 mb-1 text-gray-800 page-title">Laporan Pembayaran</h1>
                <div class="subtle">Rekap transaksi pembayaran siswa sesuai filter yang dipilih.</div>
            </div>
        </div>

        {{-- Filter --}}
        <div class="card shadow-sm mb-4 border-0 filter-card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.laporan-pembayaran.index') }}">
                    <div class="row g-3 align-items-end">

                        <div class="col-12 col-md-3">
                            <label class="mb-1 font-weight-bold">Status</label>
                            <select name="status" class="form-control form-control-sm">
                                <option value="">-- Semua --</option>
                                <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>Diterima
                                </option>
                                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak
                                </option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="mb-1 font-weight-bold">Bulan</label>
                            <select name="bulan" class="form-control form-control-sm">
                                <option value="">-- Semua --</option>
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="mb-1 font-weight-bold">Dari Tanggal</label>
                            <input type="date" name="tanggal_awal" class="form-control form-control-sm"
                                value="{{ request('tanggal_awal') }}">
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="mb-1 font-weight-bold">Sampai Tanggal</label>
                            <input type="date" name="tanggal_akhir" class="form-control form-control-sm"
                                value="{{ request('tanggal_akhir') }}">
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="d-flex gap-2 justify-content-md-end">
                                <button type="submit" class="btn btn-primary btn-sm btn-round">
                                    <i class="fas fa-filter mr-1"></i> Terapkan Filter
                                </button>

                                <a href="{{ route('admin.laporan-pembayaran.pdf', request()->query()) }}" target="_blank"
                                    class="btn btn-danger btn-sm btn-round">
                                    <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                                </a>

                                <a href="{{ route('admin.laporan-pembayaran.index') }}"
                                    class="btn btn-outline-secondary btn-sm btn-round">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </a>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>


        {{-- Tabel Laporan --}}
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive table-wrap">
                    <table class="table table-sm table-striped table-bordered mb-0">
                        <thead>
                            <tr class="text-center">
                                <th style="width:5%">No</th>
                                <th style="width:15%">Tanggal</th>
                                <th style="width:25%">Nama Siswa</th>
                                <th style="width:15%">Program</th>
                                <th style="width:15%">Total Bayar</th>
                                <th style="width:10%">Metode</th>
                                <th style="width:7%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pembayarans as $i => $p)
                                @php
                                    $pendaftaran = $p->pendaftaran;
                                    $siswa = optional($pendaftaran)->siswa;
                                    $user = optional($pendaftaran)->user;
                                    $kategori = optional($pendaftaran)->kategori;

                                    // Nama siswa: prioritas dari tabel siswa, kalau tidak ada pakai user
                                    $namaSiswa = optional($siswa)->nama_lengkap ?? (optional($user)->name ?? '-');

                                    // Program: utamakan dari kategori (nama / nama_kategori),
                                    // lalu dari siswa->kategori_program, lalu dari pendaftaran / pembayaran
                                    $program =
                                        optional($kategori)->nama ??
                                        (optional($kategori)->nama_kategori ??
                                            (optional($siswa)->kategori_program ??
                                                (optional($pendaftaran)->program ?? ($p->program ?? '-'))));

                                    // Total bayar (sesuaikan dengan kolom di tabel)
                                    $total = $p->jumlah_bayar ?? ($p->total_bayar ?? ($p->total ?? 0));

                                    // Normalisasi status (penting!)
                                    $st = strtolower(trim($p->status ?? ''));

                                    // Warna badge saja
                                    $badgeClass = match ($st) {
                                        'diterima' => 'badge-success',
                                        'pending' => 'badge-warning',
                                        'ditolak' => 'badge-danger',
                                        default => 'badge-secondary',
                                    };

                                    // Label rapi
                                    $labelStatus = match ($st) {
                                        'diterima' => 'Diterima',
                                        'pending' => 'Pending',
                                        'ditolak' => 'Ditolak',
                                        default => $p->status ?? '-',
                                    };
                                @endphp

                                <tr>
                                    <td class="text-center">{{ $pembayarans->firstItem() + $i }}</td>
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($p->created_at)->format('d-m-Y H:i') }}
                                    </td>
                                    <td>{{ $namaSiswa }}</td>
                                    <td>{{ $program }}</td>
                                    <td class="text-right">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">{{ $p->metode_pembayaran ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-status {{ $badgeClass }}">
                                            {{ $labelStatus }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Belum ada data pembayaran sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- pagination --}}
                <div class="d-flex justify-content-end mt-3">
                    {{ $pembayarans->withQueryString()->links() }}
                </div>
            </div>
        </div>

    </div>
@endsection
