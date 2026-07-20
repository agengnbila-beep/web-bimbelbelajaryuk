@extends('layouts.admin')
@section('title', 'Belajar Yuk Jambi')
@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 kelas-title">Data Kelas</h1>

                <div class="mt-1">
                    <p class="text-muted mb-1">
                        Daftar kelas yang terbentuk dari pendaftaran yang telah dikonfirmasi.
                    </p>

                    <a href="{{ route('admin.konfirmasi-pendaftaran.index') }}"
                        class="badge bg-light text-primary border text-decoration-none
                      d-inline-flex align-items-center gap-1 px-3 py-2
                      hover-shadow">
                        <i class="bi bi-clock-history"></i>
                        <span>Ubah jadwal kelas melalui <strong>Konfirmasi Pendaftaran</strong></span>
                        <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>


        {{-- Card --}}
        <div class="card shadow-sm border-0 kelas-card">
            <div class="card-header bg-white border-0 kelas-card-header">
                <div class="d-flex align-items-center">
                    <span class="kelas-icon me-2">
                        <i class="fas fa-layer-group"></i>
                    </span>
                    <div>
                        <h6 class="mb-0 fw-bold text-primary">Daftar Kelas</h6>

                    </div>
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 custom-kelas-table custom-bordered-table">
                        <thead>
                            <tr>
                                <th style="width:60px">No</th>
                                <th style="width:140px">Kategori</th>
                                <th style="width:140px">Kode Kelas</th>
                                <th>Daftar Siswa</th>
                                <th style="width:190px">Mapel</th>
                                <th style="width:110px">Hari</th>
                                <th style="width:90px">Jam</th>
                                <th class="text-center" style="width:170px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kelas as $k)
                                <tr>
                                    <td>{{ $kelas->firstItem() + $loop->index }}</td>

                                    {{-- Kategori --}}
                                    <td>
                                        <span class="badge badge-soft-primary">
                                            {{ $k->program ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Kode --}}
                                    <td class="fw-semibold text-gray-800">{{ $k->kode_kelas }}</td>

                                    {{-- Siswa --}}
                                    <td class="cell-wrap">
                                        @php
                                            $namaSiswa = $k->siswas->pluck('nama_lengkap')->implode(', ');
                                        @endphp
                                        <span class="text-muted small">
                                            {{ $namaSiswa !== '' ? $namaSiswa : 'Belum ada siswa' }}
                                        </span>
                                    </td>

                                    {{-- Mapel --}}
                                    <td class="cell-wrap">
                                        @php
                                            $mapelRaw = $k->mapel;
                                            $mapelArray = is_string($mapelRaw)
                                                ? json_decode($mapelRaw, true)
                                                : $mapelRaw;
                                        @endphp

                                        @if (is_array($mapelArray) && count($mapelArray))
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach ($mapelArray as $m)
                                                    <span class="badge badge-chip">{{ ucfirst($m) }}</span>
                                                @endforeach
                                            </div>
                                        @elseif (!empty($mapelRaw))
                                            <span class="badge badge-chip">{{ $mapelRaw }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    {{-- Hari --}}
                                    <td class="text-capitalize text-gray-800">{{ $k->hari_bimbel ?? '-' }}</td>

                                    {{-- Jam --}}
                                    <td class="text-gray-800">
                                        {{ $k->jam_mulai ? \Carbon\Carbon::parse($k->jam_mulai)->format('H:i') : '-' }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.kelas.show', $k->idkelas) }}"
                                                class="btn btn-sm btn-outline-primary btn-round d-inline-flex align-items-center gap-2 px-3">
                                                <i class="fas fa-eye"></i>
                                                <span> Detail</span>
                                            </a>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Belum ada data kelas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Menampilkan {{ $kelas->firstItem() }} - {{ $kelas->lastItem() }}
                            dari {{ $kelas->total() }} data
                        </small>

                        {{ $kelas->links() }}
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection

@push('styles')
    <style>
        /* Card */
        .kelas-card {
            overflow: hidden;
        }

        .kelas-card-header {
            padding: 14px 18px;
        }

        .kelas-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(78, 115, 223, .12);
            color: #4e73df;
        }

        /* Table header */
        .custom-kelas-table thead th {
            background: #f8f9fc;
            color: #4e73df;
            font-weight: 900;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            white-space: nowrap;
            padding: 12px 12px;
        }

        /* ===== Garis setiap kolom (vertical + horizontal) ===== */
        .custom-bordered-table {
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #e3e6f0;
            overflow: hidden;
            background: #fff;
        }

        .custom-bordered-table th,
        .custom-bordered-table td {
            border-right: 1px solid #e3e6f0;
            border-bottom: 1px solid #e3e6f0;
            padding: 12px 12px;
            vertical-align: middle !important;
        }

        .custom-bordered-table th:last-child,
        .custom-bordered-table td:last-child {
            border-right: 0;
        }

        .custom-bordered-table tbody tr:last-child td {
            border-bottom: 0;
        }

        /* Zebra halus */
        .custom-bordered-table tbody tr:nth-child(even) td {
            background: #fafbff;
        }

        /* Hover halus */
        .custom-bordered-table tbody tr:hover td {
            background: #f3f4ff;
        }

        /* Badge kategori */
        .badge-soft-primary {
            background: rgba(78, 115, 223, .12);
            color: #4e73df;
            border: 1px solid rgba(78, 115, 223, .25);
            font-weight: 800;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: .75rem;
        }

        /* Badge mapel (chip) */
        .badge-chip {
            background: #ffffff;
            border: 1px solid #e3e6f0;
            color: #2e2f37;
            font-weight: 700;
            border-radius: 10px;
            padding: 4px 8px;
            font-size: .72rem;
        }

        /* Text wrap agar rapih */
        .cell-wrap {
            max-width: 320px;
            white-space: normal;
            word-break: break-word;
        }

        /* Buttons */
        .btn-round {
            border-radius: 10px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .kelas-title {
            font-weight: 800;
            letter-spacing: -.3px;
        }

        .hover-shadow {
            border-radius: 999px;
            transition: all .2s ease;
        }

        .hover-shadow:hover {
            background-color: #eef2ff;
            box-shadow: 0 6px 18px rgba(78, 115, 223, .18);
            transform: translateY(-1px);
        }
    </style>
@endpush
