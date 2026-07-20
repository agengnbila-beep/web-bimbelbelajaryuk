@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@push('styles')
    <style>
        .badge.badge-success {
            background-color: #1cc88a !important;
            color: #fff !important;
        }

        .badge.badge-warning {
            background-color: #f6c23e !important;
            color: #212529 !important;
        }

        .badge.badge-danger {
            background-color: #e74a3b !important;
            color: #fff !important;
        }

        .badge.badge-secondary {
            background-color: #858796 !important;
            color: #fff !important;
        }
    </style>
@endpush



@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-1 text-gray-800 pembayaran-title">Detail Pembayaran</h1>

        @php
            $statusClass = [
                'diterima' => 'success',
                'menunggu' => 'warning',
                'ditolak' => 'danger',
            ];
        @endphp


        <div class="card shadow border-left-primary mb-4">
            {{-- HEADER --}}
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 font-weight-bold text-primary">
                        <i class="fas fa-user mr-1"></i>
                        {{ $pembayaran->pendaftaran->nama_lengkap ?? '-' }}
                    </h6>
                    <small class="text-muted">Detail transaksi pembayaran</small>
                </div>

                <span
                    class="badge badge-{{ $statusClass[$pembayaran->status] ?? 'secondary' }} px-3 py-2 shadow-sm
    {{ $pembayaran->status == 'menunggu' ? 'text-dark' : 'text-white' }}">
                    {{ ucfirst($pembayaran->status) }}
                </span>

            </div>

            {{-- BODY --}}
            <div class="card-body">
                <div class="row">

                    {{-- DATA SISWA --}}
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-id-card mr-1"></i> Data Siswa
                                </h6>

                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th width="40%">Nama</th>
                                        <td>: {{ $pembayaran->pendaftaran->nama_lengkap ?? '-' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Kategori</th>
                                        @php
                                            $k = $pembayaran->pendaftaran->kategori ?? null;
                                            $namaKategori = $k
                                                ? $k->nama ??
                                                    ($k->nama_kategori ??
                                                        ($k->kategori_program ?? 'Kategori #' . $k->id))
                                                : '-';
                                        @endphp
                                        <td>: {{ $namaKategori }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- INFO PEMBAYARAN --}}
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="text-success font-weight-bold mb-3">
                                    <i class="fas fa-credit-card mr-1"></i> Info Pembayaran
                                </h6>

                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th width="40%">Metode</th>
                                        <td>: {{ $pembayaran->metode_pembayaran }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nominal</th>
                                        <td class="font-weight-bold text-success">
                                            : Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal</th>
                                        <td>: {{ $pembayaran->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- BUKTI PEMBAYARAN --}}
                @if ($pembayaran->bukti_pembayaran)
                    <hr>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file-alt text-primary mr-2"></i>
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank"
                            class="btn btn-outline-primary btn-sm">
                            Lihat Bukti Pembayaran
                        </a>
                    </div>
                @endif

                {{-- AKSI --}}
                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('admin.data-pembayaran.index') }}" class="btn btn-light border shadow-sm px-4">
                        <i class="fas fa-arrow-left mr-2 text-muted"></i> Kembali
                    </a>
                </div>


            </div>
        </div>

    </div>
@endsection
