@extends('layouts.admin')
@section('title', 'Belajar Yuk Jambi')
@section('content')
    <div class="container-fluid py-4 kategori-page">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 kategori-title">Kategori Kelas</h1>
                <div class="text-muted small">Kelola kategori program, deskripsi, dan harga.</div>
            </div>

            <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-round px-3">
                <i class="fas fa-plus me-1"></i> Tambah Kategori
            </a>
        </div>

        <div class="card shadow-sm border-0 kategori-card">
            <div class="card-header bg-white border-0 kategori-cardheader">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center">
                        <span class="kategori-icon me-2"><i class="fas fa-tags"> </i> </span>
                        <div>
                            <h6 class="mb-0 fw-bold text-primary"> Daftar Kategori Kelas </h6>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="badge badge-pill badge-primary px-3 py-2">
                            Total: {{ $kategori->count() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0 custom-bordered-table kategori-table">
                        <thead>
                            <tr>
                                <th style="width:70px" class="text-center">No</th>
                                <th style="width:220px">Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th style="width:160px">Harga</th>
                                <th style="width:180px" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($kategori as $i => $k)
                                <tr>
                                    <td class="text-center text-muted fw-semibold">{{ $i + 1 }}</td>

                                    <td class="fw-semibold text-gray-800">
                                        {{ $k->nama_kategori }}
                                    </td>

                                    <td class="desc-cell">
                                        @if ($k->deskripsi)
                                            @php
                                                // pecah deskripsi per baris
                                                $poin = preg_split("/\r\n|\n|\r/", $k->deskripsi);
                                            @endphp

                                            <ul class="mb-0 ps-3 desc-list">
                                                @foreach ($poin as $p)
                                                    @if (trim($p) !== '')
                                                        <li>{{ $p }}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="fw-semibold">
                                        <span class="harga-pill">
                                            {{ $k->harga ? 'Rp ' . number_format($k->harga, 0, ',', '.') : '-' }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('admin.kategori.edit', $k->id) }}"
                                                class="btn btn-warning btn-sm btn-round px-3">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>

                                            <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm btn-round px-3"
                                                    onclick="return confirm('Hapus kategori ini?')">
                                                    <i class="fas fa-trash me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('styles')
    <style>
        .kategori-title {
            font-weight: 800;
            letter-spacing: -.3px;
        }

        .btn-round {
            border-radius: 12px;
        }

        .kategori-card {
            border-radius: 16px;
            overflow: hidden;
        }

        .kategori-cardheader {
            padding: 14px 18px;
        }

        .kategori-icon {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(78, 115, 223, .12);
            color: #4e73df;
        }

        /* ===== garis setiap kolom (vertical + horizontal) ===== */
        .custom-bordered-table {
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #e3e6f0;
            border-radius: 14px;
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

        /* Header table */
        .kategori-table thead th {
            background: #f8f9fc;
            color: #4e73df;
            font-weight: 900;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            white-space: nowrap;
        }

        /* Zebra + hover */
        .kategori-table tbody tr:nth-child(even) td {
            background: #fafbff;
        }

        .kategori-table tbody tr:hover td {
            background: #f3f4ff;
        }

        /* Deskripsi */
        .desc-cell {
            max-width: 520px;
            white-space: normal;
            word-break: break-word;
        }

        .desc-list li {
            margin-bottom: 4px;
        }

        .desc-list li:last-child {
            margin-bottom: 0;
        }

        /* Harga pill */
        .harga-pill {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(28, 200, 138, .10);
            border: 1px solid rgba(28, 200, 138, .18);
            color: #1cc88a;
            font-weight: 800;
            font-size: .78rem;
            white-space: nowrap;
        }

        @media (max-width: 576px) {
            .desc-cell {
                max-width: 280px;
            }
        }
    </style>
@endpush
