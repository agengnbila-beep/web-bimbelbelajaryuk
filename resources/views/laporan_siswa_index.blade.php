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
        .filter-card .custom-select {}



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
            padding: .45rem .65rem;
            border-radius: 999px;
            font-weight: 800;
            font-size: .75rem;
        }

        @media (max-width: 768px) {
            .filter-actions {
                justify-content: flex-start !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h1 class="h3 mb-1 text-gray-800 page-title">Laporan Data Siswa Bimbel</h1>
                <div class="subtle">Kelola dan cetak laporan data siswa berdasarkan filter yang dipilih.</div>
            </div>
        </div>

        {{-- Filter --}}
        <div class="card shadow-sm mb-4 border-0 filter-card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.laporan-siswa.index') }}">
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label class="mb-1 font-weight-bold">Status Siswa</label>
                            <select name="status" class="form-control form-control-sm">
                                <option value="">-- Semua --</option>
                                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif
                                </option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label class="mb-1 font-weight-bold">Kategori Program</label>
                            <select name="kategori_id" class="form-control form-control-sm">
                                <option value="">-- Semua --</option>
                                @foreach ($kategoris as $kat)
                                    @php
                                        $namaKat =
                                            $kat->nama ??
                                            ($kat->nama_kategori ??
                                                ($kat->kategori_program ?? 'Kategori #' . $kat->id));
                                    @endphp
                                    <option value="{{ $kat->id }}"
                                        {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                        {{ $namaKat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- ✅ Rentang tanggal --}}
                        <div class="form-group col-md-3">
                            <label class="mb-1 font-weight-bold">Dari Tanggal</label>
                            <input type="date" name="tgl_mulai" class="form-control form-control-sm"
                                value="{{ request('tgl_mulai') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label class="mb-1 font-weight-bold">Sampai Tanggal</label>
                            <input type="date" name="tgl_selesai" class="form-control form-control-sm"
                                value="{{ request('tgl_selesai') }}">
                        </div>

                        <div class="form-group col-12 d-flex align-items-end justify-content-end filter-actions">
                            <button type="submit" class="btn btn-primary btn-sm btn-round mr-2">
                                <i class="fas fa-filter mr-1"></i> Terapkan Filter
                            </button>

                            <a href="{{ route('admin.laporan-siswa.pdf', request()->query()) }}" target="_blank"
                                class="btn btn-danger btn-sm btn-round mr-2">
                                <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
                            </a>

                            <a href="{{ route('admin.laporan-siswa.index') }}"
                                class="btn btn-outline-secondary btn-sm btn-round">
                                <i class="fas fa-undo mr-1"></i> Reset
                            </a>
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
                                <th style="width: 5%">No</th>
                                <th style="width: 30%">Nama Siswa</th>
                                <th style="width: 150px;">No Handphone</th>
                                {{-- ✅ kolom baru --}}
                                <th style="width: 170px;">Tanggal & Jam Mendaftar</th>
                                <th style="width: 15%">Kategori</th>
                                <th style="width: 25%">Hari &amp; Jam Bimbel</th>
                                <th style="width: 15%">Status Siswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswas as $i => $siswa)
                                @php
                                    $namaKelas = $siswa->kelas ?: '-';
                                    $namaKategori = $siswa->kategori_program ?: '-';
                                    $hari = $siswa->hari_bimbel ? ucfirst($siswa->hari_bimbel) : '-';
                                    $jam = $siswa->jam_mulai
                                        ? \Carbon\Carbon::parse($siswa->jam_mulai)->format('H:i')
                                        : '00:00';

                                    $noHp = optional($siswa->pendaftaran)->no_hp ?? '-';

                                    // ✅ Tanggal mendaftar dari tabel pendaftaran (created_at)
                                    $tglMendaftar = optional($siswa->pendaftaran)->created_at
                                        ? \Carbon\Carbon::parse(optional($siswa->pendaftaran)->created_at)->format(
                                            'd M Y H:i',
                                        )
                                        : '-';

                                    $status = strtolower($siswa->status_siswa ?? '');
                                    $badgeClass = match ($status) {
                                        'aktif' => 'badge-success',
                                        'nonaktif' => 'badge-danger',
                                        default => 'badge-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $siswas->firstItem() + $i }}</td>
                                    <td>
                                        <div class="font-weight-bold text-gray-800">{{ $siswa->nama_lengkap }}</div>
                                    </td>

                                    <td>{{ $noHp }}</td>

                                    {{-- ✅ isi kolom baru --}}
                                    <td class="text-center">{{ $tglMendaftar }}</td>

                                    <td>{{ $namaKategori }}</td>
                                    <td>{{ $hari }}, {{ $jam }} WIB</td>
                                    <td class="text-center">
                                        <span class="badge badge-status {{ $badgeClass }}">
                                            {{ ucfirst($siswa->status_siswa) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- ✅ colspan jadi 7 karena kolom nambah 1 --}}
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                        Belum ada data siswa sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $siswas->withQueryString()->links() }}
                </div>
            </div>
        </div>

    </div>
@endsection
