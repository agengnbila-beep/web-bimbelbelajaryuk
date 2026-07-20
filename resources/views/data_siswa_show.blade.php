@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex align-items-start justify-content-between mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 siswa-title">Detail Data Siswa Bimbel</h1>
                <div class="text-muted">Informasi lengkap data dan status siswa.</div>
            </div>
        </div>

        <div class="card border-0 shadow-sm siswa-card">
            {{-- Card Header --}}
            <div class="card-header bg-white border-0 p-4 siswa-card-header">
                <div class="d-flex flex-wrap align-items-center gap-3">


                    <div class="flex-grow-1">
                        <h5 class="mb-1 fw-bold text-dark">
                            {{ $siswa->nama_lengkap }}
                        </h5>

                        <span class="badge bg-light text-primary border rounded-pill px-3 py-1">
                            {{ $siswa->kategori_program }}
                        </span>
                    </div>


                    <div class="text-end ms-auto">
                        <div class="text-muted small mb-1">Status</div>
                        <span
                            class="badge px-3 py-2 rounded-pill
                        {{ $siswa->status_siswa === 'aktif' ? 'bg-success' : 'badge bg-danger text-white' }}">
                            {{ ucfirst($siswa->status_siswa) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="row g-4">

                    {{-- Kiri: Data siswa + Mapel + Jadwal --}}
                    <div class="col-lg-7">

                        <div class="section-card">
                            <div class="section-title">
                                <i class="fa fa-id-card me-2"></i>Data Siswa
                            </div>

                            <div class="info-row">
                                <div class="info-label">Nama Lengkap</div>
                                <div class="info-value">{{ $siswa->nama_lengkap }}</div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Jenjang / Kelas</div>
                                <div class="info-value">{{ $siswa->jenjang }} {{ $siswa->kelas }}</div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Kategori Program</div>
                                <div class="info-value">{{ $siswa->kategori_program }}</div>
                            </div>

                            <div class="info-row align-items-start">
                                <div class="info-label">Mata Pelajaran</div>
                                <div class="info-value">
                                    @php
                                        $labelMapel = [
                                            'math' => 'Math',
                                            'english' => 'English',
                                            'science' => 'Science',
                                            'calistung' => 'Calistung',
                                        ];

                                        $mapel = $siswa->pendaftaran->mata_pelajaran ?? ($siswa->mata_pelajaran ?? []);
                                    @endphp

                                    @if (!empty($mapel))
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach (collect($mapel) as $k)
                                                <span
                                                    class="badge bg-light text-dark border rounded-pill px-3 py-2 mapel-chip">
                                                    {{ $labelMapel[$k] ?? ucfirst($k) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Hari Bimbel</div>
                                <div class="info-value">{{ $siswa->hari_bimbel ? ucfirst($siswa->hari_bimbel) : '-' }}
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Jam </div>
                                <div class="info-value">
                                    @if ($siswa->jam_mulai)
                                        {{ \Carbon\Carbon::parse($siswa->jam_mulai)->format('H:i') }} WIB
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Peserta --}}
                        <div class="section-card mt-4">
                            <div class="section-title">
                                <i class="fa fa-users me-2"></i>Keseluruhan nama siswa yang mendaftar
                            </div>

                            @if ($temanKelas->count() <= 1)
                                <div class="text-muted small mb-0">
                                    Belum ada peserta lain dalam kelas ini.
                                </div>
                            @else
                                <ul class="list-group list-group-flush peserta-list">
                                    @foreach ($temanKelas as $t)
                                        <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="dot"></span>
                                                <span>{{ $t->nama_lengkap }}</span>
                                            </div>
                                            @if ($t->id === $siswa->id)
                                                <span
                                                    class="badge bg-light text-primary border rounded-pill px-3 py-2">Siswa
                                                    ini</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                    </div>

                    {{-- Kanan: Timestamp --}}
                    <div class="col-lg-5">
                        <div class="section-card sticky-side">
                            <div class="section-title">
                                <i class="fa fa-clock me-2"></i>Informasi Sistem
                            </div>

                            <div class="info-row">
                                <div class="info-label">Dibuat</div>
                                <div class="info-value text-muted">{{ $siswa->created_at->format('d M Y H:i') }}</div>
                            </div>

                            <div class="info-row mb-0">
                                <div class="info-label">Terakhir diubah</div>
                                <div class="info-value text-muted">{{ $siswa->updated_at->format('d M Y H:i') }}</div>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('admin.data-siswa.index') }}" class="btn btn-secondary w-100 btn-back">
                                    <i class="fa fa-arrow-left me-2"></i>Kembali ke Data Siswa
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Styles --}}
    <style>
        /* card utama */
        .siswa-card {
            border-radius: 18px;
            overflow: hidden;
        }

        .siswa-card-header {
            border-bottom: 1px solid #f1f3f9;
            background:
                radial-gradient(1200px 200px at 10% -40%, rgba(78, 115, 223, .18), transparent 60%),
                radial-gradient(900px 200px at 80% -40%, rgba(28, 200, 138, .14), transparent 60%),
                #fff;
        }

        /* avatar */
        .avatar-circle {
            width: 56px;
            height: 56px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #4e73df;
            color: #fff;
            font-weight: 800;
            font-size: 18px;
        }

        /* section card */
        .section-card {
            background: #fff;
            border: 1px solid #eef0f6;
            border-radius: 16px;
            padding: 18px;
            transition: .15s ease;
        }

        .section-card:hover {
            box-shadow: 0 10px 24px rgba(31, 45, 61, .06);
        }

        .section-title {
            font-weight: 800;
            color: #2f2450;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
        }

        /* info rows */
        .info-row {
            display: flex;
            gap: 14px;
            padding: 11px 0;
            border-bottom: 1px dashed #e9ecf5;
        }

        .info-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .info-label {
            width: 42%;
            color: #6c757d;
            font-weight: 700;
            font-size: .92rem;
        }

        .info-value {
            width: 58%;
            font-weight: 700;
            color: #222;
            font-size: .92rem;
        }

        /* chip mapel */
        .mapel-chip {
            background: #fbfcff !important;
        }

        /* list peserta */
        .peserta-list .list-group-item {
            border: 0;
            border-top: 1px solid #f3f5fb;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .peserta-list .list-group-item:first-child {
            border-top: 0;
            padding-top: 0;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: rgba(78, 115, 223, .35);
            display: inline-block;
        }

        .btn {
            border-radius: 12px;
            font-weight: 700;
        }

        .btn-back {
            padding: .8rem 1rem;
        }

        /* sticky kanan biar enak dibaca */
        @media (min-width: 992px) {
            .sticky-side {
                position: sticky;
                top: 90px;
            }
        }

        .dot-sm {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #4e73df;
            display: inline-block;
        }
    </style>
@endsection
