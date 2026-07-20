@extends('layouts.siswa')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <section class="status-hero py-5">
        <div class="container">

            {{-- HEADER --}}
            <div class="mb-4">
                <span class="badge rounded-pill px-3 py-2 mb-2 status-pill">
                    ✅ Cek progres pendaftaran dan pembayaranmu di sini
                </span>
                <h2 class="mb-2 status-title">Status Pendaftaran & Pembayaran</h2>
                <p class="text-muted mb-0">
                    Di halaman ini kamu bisa melihat progres pendaftaran bimbel.
                </p>
            </div>

            @if (session('success'))
                <div class="alert alert-success status-alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pendaftaran --}}
            <div class="card mb-4 border-0 shadow-sm status-card">
                <div class="card-body">
                    <h4 class="mb-3 section-title">Status Pendaftaran</h4>
                    @if ($pendaftaran)
                        <p class="mb-1"><strong>Nama:</strong> {{ $pendaftaran->nama_lengkap }}</p>
                        <p><strong>Kategori Program:</strong>
                            {{ optional($pendaftaran->kategori)->nama ?? (optional($pendaftaran->kategori)->nama_kategori ?? '-') }}
                        </p>
                        <p class="mb-1"><strong>Hari Bimbel:</strong> {{ ucfirst($pendaftaran->hari_bimbel) }}</p>
                        <p class="mb-3"><strong>Jam Mulai:</strong> {{ $pendaftaran->jam_mulai }}</p>
                        <span
                            class="badge status-badge
                    @if ($pendaftaran->status === 'diterima') bg-success
                    @elseif($pendaftaran->status === 'ditolak') bg-danger
                    @else bg-warning text-dark @endif">
                            {{ ucfirst($pendaftaran->status ?? 'pending') }}
                        </span>
                    @else
                        <p class="text-muted mb-0">Kamu belum mengisi form pendaftaran.</p>
                    @endif
                </div>
            </div>

            {{-- STATUS PEMBAYARAN --}}
            <div class="card mb-4 border-0 shadow-sm status-card">
                <div class="card-body">
                    <h4 class="mb-3 section-title">Status Pembayaran</h4>

                    @php
                        // coba ambil nama metode dari beberapa kemungkinan kolom
                        $metode =
                            data_get($pembayaran, 'metode') ??
                            (data_get($pembayaran, 'metode_pembayaran') ?? data_get($pembayaran, 'metode_bayar'));
                    @endphp

                    <p><strong>Metode:</strong>
                        {{ $metode ?? '-' }}
                    </p>

                    <p><strong>Nominal:</strong>
                        Rp
                        {{ $pembayaran ? number_format($pembayaran->jumlah_bayar, 0, ',', '.') : number_format(0, 0, ',', '.') }}
                    </p>

                    @php
                        $statusBayar = data_get($pembayaran, 'status') ?? data_get($pembayaran, 'status_pembayaran');
                    @endphp

                    <p><strong>Status:</strong>
                        @if ($statusBayar)
                            <span
                                class="badge status-badge bg-{{ $statusBayar == 'diterima' ? 'success' : 'warning' }} {{ $statusBayar == 'diterima' ? '' : 'text-dark' }}">
                                {{ ucfirst($statusBayar) }}
                            </span>
                        @else
                            <span class="badge status-badge bg-warning text-dark">Pending</span>
                        @endif
                    </p>
                </div>
            </div>

            {{-- JADWAL BIMBEL --}}
            <div class="card mb-4 border-0 shadow-sm status-card">
                <div class="card-body">
                    <h2 class="mb-3 section-title">Jadwal Bimbel</h2>

                    @if ($pendaftaran && $pendaftaran->hari_bimbel && $pendaftaran->jam_mulai)
                        <p>Hari Bimbel: {{ ucfirst($pendaftaran->hari_bimbel) }}</p>
                        <p>Jam Mulai: {{ \Carbon\Carbon::parse($pendaftaran->jam_mulai)->format('H:i') }}</p>
                    @else
                        <p>Belum ada jadwal resmi. Jadwal akan muncul setelah admin menyusunnya.</p>
                    @endif

                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary mt-3">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>

        </div>
    @endsection

    @push('styles')
        <style>
            .status-hero {
                background: linear-gradient(180deg, #ffeef9 0%, #ffffff 40%, #f7f9ff 100%);
            }

            .status-title {
                color: #2f2450;
                font-weight: 700;
            }

            .status-pill {
                background: rgba(255, 111, 216, 0.16);
                color: #cc2c9b;
                font-size: 0.8rem;
                font-weight: 600;
            }

            .status-alert {
                border-radius: 12px;
            }

            .status-card {
                border-radius: 18px;
            }

            .section-title {
                font-size: 1.05rem;
                font-weight: 600;
                color: #2f2450;
            }

            .status-badge {
                border-radius: 999px;
                padding-inline: 0.9rem;
                font-size: 0.78rem;
            }

            @media (max-width: 767.98px) {
                .status-title {
                    font-size: 1.5rem;
                }

                .status-hero {
                    padding-top: 3rem;
                }
            }
        </style>
    @endpush
