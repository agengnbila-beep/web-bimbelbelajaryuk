@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@push('styles')
    <style>
        .table thead th {
            background: #f8f9fc;
            border-bottom: 1px solid #e3e6f0 !important;
            font-weight: 700;
            color: #4e73df;
            white-space: nowrap;
        }

        .table td,
        .table th {
            vertical-align: middle !important;
        }

        .table-hover tbody tr:hover {
            background: #f6f7ff;
        }

        .badge-soft-success {
            background: #e7f9ee;
            color: #1cc88a;
            border: 1px solid #bfead0;
        }

        .badge-soft-secondary {
            background: #f1f3f5;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }

        .action-btn {
            min-width: 86px;
        }

        .search-wrap .form-control {
            border-radius: 10px;
        }

        .card-header-clean {
            background: #fff;
            border-bottom: 1px solid #e3e6f0;
        }

        .siswa-title {
            font-weight: 800;
            letter-spacing: -.3px;
        }

        /* TABLE BORDER FULL */
        .table {
            border: 1px solid #e3e6f0;
        }

        .table thead th {
            border: 1px solid #e3e6f0 !important;
            background: #f8f9fc;
        }

        .table tbody td {
            border: 1px solid #e3e6f0;
        }

        /* Supaya sudut lebih rapi */
        .table-responsive {

            overflow: hidden;
        }

        /* Hover lebih halus */
        .table-hover tbody tr:hover {
            background: #eef2ff;
        }

        /* Header lebih tegas */
        .table thead th {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-sm-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 siswa-title">Data Siswa Bimbel</h1>
                <div class="small text-muted">Kelola status siswa dan lihat detail pendaftaran.</div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @php
                    $total = method_exists($siswas, 'total') ? $siswas->total() : $siswas->count();
                @endphp
                <span class="badge badge-primary px-3 py-2">Total: {{ $total }}</span>
            </div>
        </div>

        <div class="card shadow-sm">
            {{-- CARD HEADER --}}
            <div class="card-header card-header-clean py-3">
                <div class="row align-items-center">
                    <div class="col-md-6 mt-2 mt-md-0 search-wrap">
                        <form method="GET" action="{{ route('admin.data-siswa.index') }}">
                            <div class="input-group">
                                <input type="text" id="tableSearch" name="q" class="form-control form-control-sm"
                                    placeholder="Cari nama / kelas / kategori / hari..." value="{{ request('q') }}"
                                    autocomplete="off">
                                <div class="input-group-append">
                                    <button class="input-group-text bg-primary text-white border-0" type="submit"
                                        style="cursor:pointer">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-sm mb-0" id="siswaTable">
                        <thead>
                            <tr>
                                <th style="width:70px">No</th>
                                <th>Nama</th>
                                <th style="width:120px">Kelas</th>
                                <th style="width:140px">Kategori</th>
                                <th style="width:180px">Hari & Jam</th>
                                <th style="width:170px">Status</th>
                                <th style="width:120px" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($siswas as $i => $s)
                                @php
                                    $hari = $s->hari_bimbel ? ucfirst($s->hari_bimbel) : null;
                                    $jam = $s->jam_mulai
                                        ? \Carbon\Carbon::parse($s->jam_mulai)->format('H:i') . ' WIB'
                                        : null;

                                    $isAktif = $s->status_siswa === 'aktif';
                                    $badgeClass = $isAktif ? 'badge-soft-success' : 'badge-soft-secondary';
                                    $badgeText = $isAktif ? 'Aktif' : 'Nonaktif';
                                @endphp

                                <tr>
                                    <td>{{ $siswas->firstItem() + $loop->index }}</td>

                                    <td>
                                        <div class="font-weight-semibold">
                                            {{ $s->nama_lengkap }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge badge-light border">
                                            {{ $s->kelas ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge badge-info">
                                            {{ $s->kategori_program ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="font-weight-bold">{{ $hari ?? '-' }}</span>
                                            <span class="small text-muted">{{ $jam ?? '-' }}</span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge {{ $badgeClass }} px-2 py-1 mr-2">
                                                {{ $badgeText }}
                                            </span>

                                            <form
                                                action="{{ route('admin.data-siswa.updateStatus', ['siswa' => $s->id]) }}"
                                                method="POST" class="m-0">
                                                @csrf
                                                @method('PATCH')

                                                <select name="status_siswa" class="form-control form-control-sm"
                                                    style="max-width:120px" onchange="this.form.submit()">
                                                    <option value="aktif" {{ $isAktif ? 'selected' : '' }}>Aktif</option>
                                                    <option value="nonaktif" {{ !$isAktif ? 'selected' : '' }}>Nonaktif
                                                    </option>
                                                </select>
                                            </form>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('admin.data-siswa.show', ['siswa' => $s->id]) }}"
                                            class="btn btn-sm btn-primary action-btn">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-2x mb-2"></i>
                                            <div class="font-weight-bold">Belum ada siswa yang terdaftar.</div>
                                            <div class="small">Data akan muncul setelah ada pendaftaran.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3 d-flex justify-content-end">
                        {{ $siswas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('tableSearch');
            if (!input) return;

            let t = null;
            input.addEventListener('input', function() {
                clearTimeout(t);
                t = setTimeout(() => {
                    // submit form GET terdekat
                    const form = input.closest('form');
                    if (form) form.submit();
                }, 350);
            });
        });
    </script>
@endpush
