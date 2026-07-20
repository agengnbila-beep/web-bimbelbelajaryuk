@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <div class="container-fluid">

        {{-- Page header --}}
        <div class="search-hero mb-4">
            <div class="d-flex align-items-start align-items-md-center justify-content-between gap-3 flex-wrap">
                <div>
                    <div class="hero-kicker">Pencarian</div>
                    <h1 class="h3 mb-1 text-white">Hasil Pencarian: "{{ $q }}"</h1>
                    <div class="text-white-50">Menampilkan hasil dari beberapa kategori data.</div>
                </div>
                <div class="hero-pill">
                    <i class="fa fa-search me-2"></i> Keyword: <span class="fw-semibold ms-1">"{{ $q }}"</span>
                </div>
            </div>
        </div>

        @if ($q === '')
            <div class="empty-state">
                <div class="empty-icon"><i class="fa fa-keyboard"></i></div>
                <div class="fw-semibold">Belum ada kata kunci</div>
                <div class="text-muted">Ketik kata kunci pada kotak pencarian di atas.</div>
            </div>
        @else
            {{-- Siswa --}}
            <div class="card card-soft mb-4 border-0">
                <div class="card-header header-primary">
                    <div class="d-flex align-items-center justify-content-between">
                        <strong class="d-flex align-items-center gap-2">
                            <span class="header-dot"></span> Siswa
                        </strong>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Jenjang / Kelas</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($siswas as $s)
                                    <tr>
                                        <td class="fw-semibold">{{ $s->nama_lengkap }}</td>
                                        <td>{{ $s->jenjang }} {{ $s->kelas }}</td>
                                        <td class="text-center">
                                            <span
                                                class="badge badge-pill
                                                @if ($s->status_siswa === 'aktif') badge-success
                                                @elseif ($s->status_siswa === 'nonaktif') badge-danger
                                                @else badge-secondary @endif">
                                                {{ ucfirst($s->status_siswa) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Tidak ada siswa yang cocok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Kelas --}}
            <div class="card card-soft mb-4 border-0">
                <div class="card-header header-info">
                    <strong class="d-flex align-items-center gap-2">
                        <span class="header-dot"></span> Kelas
                    </strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Program</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kelas as $k)
                                    <tr>
                                        <td class="fw-semibold">{{ $k->kode_kelas }}</td>
                                        <td>{{ $k->program }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Tidak ada kelas yang cocok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Pendaftaran --}}
            <div class="card card-soft mb-4 border-0">
                <div class="card-header header-success">
                    <strong class="d-flex align-items-center gap-2">
                        <span class="header-dot"></span> Pendaftaran
                    </strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendaftarans as $p)
                                    <tr>
                                        <td class="fw-semibold">{{ $p->nama_lengkap }}</td>
                                        <td>
                                            <span
                                                class="badge badge-pill
                                                {{ $p->status === 'diterima' ? 'badge-success' : ($p->status === 'pending' ? 'badge-warning' : 'badge-danger') }}">
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Tidak ada pendaftaran yang
                                            cocok.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        :root {
            --primary-1: #2f80ed;
            --primary-2: #6a5af9;
            --primary-3: #9b51e0;

            --bg: #f6f3ff;
            --card: #ffffff;
            --line: rgba(106, 90, 249, .16);

            --text: #0f172a;
            --muted: #64748b;

            --shadow: 0 14px 34px rgba(16, 24, 40, .08);
            --shadow2: 0 10px 24px rgba(16, 24, 40, .10);
        }

        /* Background halaman admin tetap aman, cuma kalau layout kamu sudah atur body, ini tetap oke */
        body {
            background: var(--bg);
        }

        /* Hero */
        .search-hero {
            border-radius: 18px;
            padding: 20px 22px;
            background:
                radial-gradient(900px circle at 20% 10%, rgba(255, 255, 255, .22), transparent 45%),
                linear-gradient(135deg, var(--primary-1), var(--primary-2) 55%, var(--primary-3));
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .search-hero::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -80px;
            width: 240px;
            height: 240px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .14);
        }

        .hero-kicker {
            font-size: .82rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .70);
            margin-bottom: 6px;
            font-weight: 700;
        }

        .hero-pill {
            background: rgba(255, 255, 255, .18);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .25);
            padding: 10px 14px;
            border-radius: 999px;
            font-weight: 600;
            backdrop-filter: blur(6px);
        }

        /* Empty state */
        .empty-state {
            background: var(--card);
            border: 1px solid rgba(106, 90, 249, .10);
            border-radius: 18px;
            box-shadow: var(--shadow);
            padding: 26px;
            text-align: center;
        }

        .empty-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            margin: 0 auto 12px;
            border-radius: 16px;
            background: rgba(106, 90, 249, .08);
            color: rgba(106, 90, 249, 1);
            font-size: 22px;
        }

        /* Card */
        .card-soft {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--shadow);
            background: var(--card);
            border: 1px solid rgba(106, 90, 249, .10);
        }

        .card-header {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .06em;
            font-size: .85rem;
            border-bottom: 0;
            padding: 14px 18px;
        }

        .header-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .95);
            display: inline-block;
        }

        .header-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--primary-1), var(--primary-2));
        }

        .header-info {
            color: #fff;
            background: linear-gradient(135deg, #0ea5e9, var(--primary-2));
        }

        .header-success {
            color: #fff;
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        /* Table */
        .table-modern {
            margin: 0;
        }

        .table-modern thead th {
            background: rgba(106, 90, 249, .06);
            color: rgba(106, 90, 249, 1);
            font-weight: 800;
            border-bottom: 1px solid rgba(106, 90, 249, .14);
            padding: 14px 16px;
            white-space: nowrap;
        }

        .table-modern td {
            vertical-align: middle !important;
            padding: 14px 16px;
            border-top: 1px solid rgba(106, 90, 249, .08);
        }

        .table-modern tbody tr {
            transition: .15s ease;
        }

        .table-modern tbody tr:hover {
            background: rgba(106, 90, 249, .06);
        }

        /* Badge lebih modern */
        .badge {
            font-size: .82rem;
            font-weight: 750;
        }

        .badge-pill {
            border-radius: 999px;
            padding: 8px 12px;
            border: 1px solid rgba(15, 23, 42, .08);
        }

        .badge-success {
            background: rgba(34, 197, 94, .14) !important;
            color: #166534 !important;
            border-color: rgba(34, 197, 94, .22) !important;
        }

        .badge-warning {
            background: rgba(245, 158, 11, .18) !important;
            color: #92400e !important;
            border-color: rgba(245, 158, 11, .28) !important;
        }

        .badge-danger {
            background: rgba(239, 68, 68, .16) !important;
            color: #991b1b !important;
            border-color: rgba(239, 68, 68, .26) !important;
        }

        .badge-secondary {
            background: rgba(100, 116, 139, .14) !important;
            color: #334155 !important;
            border-color: rgba(100, 116, 139, .22) !important;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .search-hero {
                padding: 16px;
            }

            .card-header {
                padding: 12px 14px;
            }

            .table-modern thead th,
            .table-modern td {
                padding: 12px 12px;
            }
        }
    </style>
@endpush
