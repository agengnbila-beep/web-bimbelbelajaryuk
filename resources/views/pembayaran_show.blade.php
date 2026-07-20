@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Detail Pembayaran</h1>

        <div class="card shadow mb-4">
            {{-- HEADER --}}
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    Informasi Pembayaran
                </h6>

                <span
                    class="badge
                    @if ($pembayaran->status === 'diterima') badge-success
                    @elseif($pembayaran->status === 'ditolak') badge-danger
                    @else badge-warning @endif">
                    {{ ucfirst($pembayaran->status) }}
                </span>
            </div>

            {{-- BODY --}}
            <div class="card-body">
                <div class="row">
                    @php
                        // Relasi ke pendaftaran dan kategori (jika ada)
                        $pendaftaran = $pembayaran->pendaftaran ?? null;
                        $kategori = optional($pendaftaran)->kategori;

                        $namaProgram = $kategori->nama_kategori ?? ($kategori->nama ?? '-');

                        // Label metode pembayaran yang lebih rapi
                        $labelMetode =
                            [
                                'transfer_bank' => 'Transfer Bank',
                                'e_wallet' => 'E-Wallet',
                                'tunai' => 'Tunai',
                            ][$pembayaran->metode_pembayaran] ?? $pembayaran->metode_pembayaran;

                        // Rincian jumlah bayar (total = program + pendaftaran 200.000)
                        $totalBayar = (int) $pembayaran->jumlah_bayar;
                        $biayaPendaftaran = 200000;
                        $biayaProgram = max($totalBayar - $biayaPendaftaran, 0);
                    @endphp

                    {{-- KOLOM KIRI: DETAIL TEKS --}}
                    <div class="col-md-6 mb-3">
                        <p><strong>Nama Siswa:</strong> {{ $pembayaran->user->name }}</p>

                        @if ($pendaftaran)
                            <p><strong>Program:</strong> {{ $namaProgram }}</p>
                        @endif

                        <p class="mb-1">
                            <strong>Jumlah Bayar (Total):</strong>
                            Rp {{ number_format($totalBayar, 0, ',', '.') }}
                        </p>
                        <p class="mb-1 text-muted" style="font-size: 0.9rem;">
                            Biaya Program:
                            <strong>Rp {{ number_format($biayaProgram, 0, ',', '.') }}</strong><br>
                            Biaya Pendaftaran:
                            <strong>Rp {{ number_format($biayaPendaftaran, 0, ',', '.') }}</strong>
                        </p>

                        <p class="mt-2">
                            <strong>Metode:</strong> {{ $labelMetode }}
                        </p>

                        <p>
                            <strong>Status:</strong>
                            <span
                                class="badge
                                @if ($pembayaran->status === 'diterima') badge-success
                                @elseif($pembayaran->status === 'ditolak') badge-danger
                                @else badge-warning @endif">
                                {{ ucfirst($pembayaran->status) }}
                            </span>
                        </p>

                        @if ($pembayaran->created_at)
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                Dibuat pada: {{ $pembayaran->created_at->format('d M Y H:i') }}
                            </p>
                        @endif
                    </div>

                    {{-- KOLOM KANAN: GAMBAR --}}
                    <div class="col-md-6 mb-3">
                        <p><strong>Bukti Pembayaran:</strong></p>

                        @if ($pembayaran->bukti_pembayaran)
                            <div class="border rounded p-2 d-inline-block">
                                <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                        alt="Bukti Pembayaran"
                                        style="max-width: 320px; cursor: pointer; border-radius: 6px;">
                                </a>
                            </div>
                        @else
                            <p class="text-muted">- Belum ada bukti pembayaran -</p>
                        @endif
                    </div>


                </div>

                {{-- ACTION BAR --}}
                @php
                    $status = strtolower($pembayaran->status ?? 'pending');
                @endphp

                <div class="action-bar d-flex justify-content-between align-items-center flex-wrap">

                    {{-- KIRI --}}
                    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-secondary btn-round mb-2">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>

                    {{-- KANAN --}}
                    @if ($status === 'pending')
                        <div class="d-flex align-items-center">

                            <form action="{{ route('admin.pembayaran.approve', $pembayaran->id) }}" method="POST"
                                class="mr-2">
                                @csrf
                                <button type="submit" class="btn btn-success btn-round"
                                    onclick="return confirm('Terima pembayaran ini?')">
                                    <i class="fas fa-check mr-1"></i> Terima
                                </button>
                            </form>

                            <form action="{{ route('admin.pembayaran.reject', $pembayaran->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-round"
                                    onclick="return confirm('Tolak pembayaran ini?')">
                                    <i class="fas fa-times mr-1"></i> Tolak
                                </button>
                            </form>

                        </div>
                    @else
                        <span class="text-muted">Pembayaran sudah diproses.</span>
                    @endif
                </div>

            </div>
        </div>

    </div>
@endsection
