@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 beranda-title">Beranda Admin</h1>
            <span class="text-muted small">
                Selamat datang, Admin. Berikut ringkasan aktivitas bimbel hari ini.
            </span>
        </div>

        {{-- STATISTIK UTAMA --}}
        <div class="row">

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Siswa Aktif
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ $totalSiswaAktif }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Kelas
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ $totalKelas }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-school fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pendaftaran Menunggu
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ $pendaftaranPending }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Pembayaran Pending
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                {{ $pembayaranPending }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- PENDAPATAN BULAN INI --}}
        <div class="row mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Pendapatan Bulan Ini
                            </div>
                            <div class="h4 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ROW 2: PENDAFTARAN & PEMBAYARAN --}}
        <div class="row">

            {{-- Pendaftaran Terbaru --}}
            <div class="col-xl-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header py-2">
                        <h6 class="m-0 font-weight-bold text-primary">Pendaftaran Terbaru</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped table-hover mb-0">
                                <thead class="thead-light">
                                    <tr class="text-center">
                                        <th>Nama</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendaftaranTerbaru as $p)
                                        <tr>
                                            <td>{{ $p->nama_lengkap ?? optional($p->user)->name }}</td>
                                            <td class="text-center">
                                                <span
                                                    class="badge 
{{ $p->status === 'diterima'
    ? 'badge-success'
    : ($p->status === 'pending' // Pastikan status 'pending' di sini
        ? 'badge-warning'
        : ($p->status === 'ditolak'
            ? 'badge-danger'
            : 'badge-secondary')) }}">
                                                    {{ ucfirst($p->status) }}
                                                </span>

                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                Belum ada pendaftaran.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pembayaran Terakhir --}}
            <div class="col-xl-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header py-2">
                        <h6 class="m-0 font-weight-bold text-success">Pembayaran Terakhir</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped table-hover mb-0">
                                <thead class="thead-light">
                                    <tr class="text-center">
                                        <th>Nama Siswa</th>
                                        <th>Nominal</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pembayaranTerakhir as $b)
                                        @php
                                            $pendaftaran = $b->pendaftaran;
                                            $siswa = optional($pendaftaran)->siswa;
                                            $user = optional($pendaftaran)->user;

                                            // Urutan fallback nama:
                                            // 1) dari tabel siswa
                                            // 2) dari tabel pendaftarans
                                            // 3) dari user
                                            $namaSiswa =
                                                $siswa->nama_lengkap ??
                                                ($pendaftaran->nama_lengkap ?? ($user->name ?? '-'));

                                            $total = $b->jumlah_bayar ?? ($b->total_bayar ?? 0);
                                        @endphp
                                        <tr>
                                            <td>{{ $namaSiswa }}</td>
                                            <td class="text-right">
                                                Rp {{ number_format($total, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">{{ $b->metode_pembayaran ?? '-' }}</td>
                                            <td class="text-center">
                                                <span
                                                    class="badge 
        @if ($b->status == 'diterima') badge-success
        @elseif($b->status == 'pending')
            badge-warning
        @elseif($b->status == 'ditolak')
            badge-danger
        @else
            badge-secondary @endif
    ">
                                                    {{ ucfirst($b->status) }}
                                                </span>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                Belum ada pembayaran.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ROW 3: JADWAL HARI INI & QUICK ACTIONS --}}
        <div class="row">
            <div class="col-xl-8 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header py-2 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-info">
                            Jadwal Hari Ini ({{ ucfirst($hariIni) }})
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped table-hover mb-0">
                                <thead class="thead-light">
                                    <tr class="text-center">
                                        <th>Jam</th>
                                        <th>Kode Kelas</th>
                                        <th>Program</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kelasHariIni as $k)
                                        <tr>
                                            <td class="text-center">
                                                {{ \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') }} WIB
                                            </td>
                                            <td class="text-center">{{ $k->kode_kelas ?? '-' }}</td>
                                            <td class="text-center">{{ $k->program ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                Belum ada jadwal bimbel untuk hari ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="col-xl-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header py-2">
                        <h6 class="m-0 font-weight-bold text-secondary">Quick Actions</h6>
                    </div>
                    <div class="card-body">
                        {{-- pakai url() supaya aman walau nama route beda --}}
                        <a href="{{ url('/admin/konfirmasi-pendaftaran') }}" class="btn btn-primary btn-sm btn-block mb-2">
                            <i class="fas fa-check-circle mr-1"></i> Konfirmasi Pendaftaran
                        </a>

                        <a href="{{ url('/admin/pembayaran') }}" class="btn btn-success btn-sm btn-block mb-2">
                            <i class="fas fa-money-check-alt mr-1"></i> Konfirmasi Pembayaran
                        </a>

                        <a href="{{ url('/admin/kelas') }}" class="btn btn-outline-primary btn-sm btn-block mb-2">
                            <i class="fas fa-eye mr-1"></i> Lihat Kelas
                        </a>

                        <a href="{{ url('/admin/data-siswa') }}" class="btn btn-outline-success btn-sm btn-block">
                            <i class="fas fa-user-plus mr-1"></i> Data Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <style>
        .beranda-title {
            font-weight: 800;
            letter-spacing: -.3px;
            color: #1e44a5;
        }
    </style>
@endsection
