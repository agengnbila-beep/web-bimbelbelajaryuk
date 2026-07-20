@extends('layouts.admin')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 fw-bold">Detail Pendaftaran</h1>
                <div class="text-muted small">Ringkasan data pendaftaran, program, dan pengaturan jadwal.</div>
            </div>

            {{-- STATUS (pojok kanan) --}}
            <div>
                <span
                    class="badge badge-pill px-3 py-2 shadow-sm border
                    @if ($pendaftaran->status === 'diterima') badge-soft-success
                    @elseif($pendaftaran->status === 'ditolak') badge-soft-danger
                    @else badge-soft-warning @endif">
                    <i
                        class="bi
                        @if ($pendaftaran->status === 'diterima') bi-check-circle
                        @elseif($pendaftaran->status === 'ditolak') bi-x-circle
                        @else bi-clock-history @endif
                    me-1"></i>
                    {{ ucfirst($pendaftaran->status ?? 'pending') }}
                </span>
            </div>
        </div>

        {{-- CARD UTAMA --}}
        <div class="card shadow-sm border-0 rounded-16 mb-4">

            <div class="card-header bg-white border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="icon-wrap text-primary">
                            <i class="bi bi-person-badge"></i>
                        </span>
                        <div>
                            <div class="fw-bold text-primary">{{ $pendaftaran->nama_lengkap }}</div>
                            <div class="text-muted small">Detail data siswa & program bimbel</div>
                        </div>
                    </div>

                    {{-- STATUS (tetap ada juga di header card sesuai isi lama) --}}
                    <span
                        class="badge
                        @if ($pendaftaran->status === 'diterima') badge-success
                        @elseif($pendaftaran->status === 'ditolak') badge-danger
                        @else badge-warning @endif">
                        {{ ucfirst($pendaftaran->status ?? 'pending') }}
                    </span>
                </div>
            </div>

            <div class="card-body">

                {{-- ROW 1: DATA SISWA & PROGRAM --}}
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="section-card">
                            <div class="section-head">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="section-ic text-primary"><i class="bi bi-person-lines-fill"></i></span>
                                    <h5 class="mb-0 fw-bold">Data Siswa</h5>
                                </div>
                            </div>

                            <div class="section-body">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th style="width: 40%">Nama Lengkap</th>
                                        <td>: {{ $pendaftaran->nama_lengkap }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tempat, Tanggal Lahir</th>
                                        <td>: {{ $pendaftaran->ttl }}</td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>: {{ $pendaftaran->alamat }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kelas</th>
                                        <td>: {{ $pendaftaran->kelas }}</td>
                                    </tr>
                                    <tr>
                                        <th>Asal Sekolah</th>
                                        <td>: {{ $pendaftaran->asal_sekolah }}</td>
                                    </tr>
                                    <tr>
                                        <th>No HP</th>
                                        <td>: {{ $pendaftaran->no_hp }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="section-card">
                            <div class="section-head">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="section-ic text-primary"><i class="bi bi-calendar2-week"></i></span>
                                    <h5 class="mb-0 fw-bold">Program & Jadwal Bimbel (Saat Ini)</h5>
                                </div>
                            </div>

                            <div class="section-body">
                                <table class="table table-sm table-borderless mb-0">
                                    @php
                                        $kategori = $pendaftaran->kategori;
                                        $namaKategori =
                                            $kategori->nama ??
                                            ($kategori->nama_kategori ??
                                                ($kategori->kategori_program ?? 'Kategori #' . ($kategori->id ?? '')));
                                    @endphp
                                    <tr>
                                        <th style="width: 40%">Kategori Program</th>
                                        <td>: {{ $namaKategori }}</td>
                                    </tr>
                                    <tr>
                                        <th>Mata Pelajaran</th>
                                        <td>:
                                            @php
                                                $labelMapel = [
                                                    'math' => 'Math',
                                                    'english' => 'English',
                                                    'science' => 'Science',
                                                    'calistung' => 'Calistung',
                                                ];
                                            @endphp

                                            @if (!empty($pendaftaran->mata_pelajaran))
                                                {{ collect($pendaftaran->mata_pelajaran)->map(fn($k) => $labelMapel[$k] ?? ucfirst($k))->join(', ') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Hari Bimbel</th>
                                        <td>: {{ ucfirst($pendaftaran->hari_bimbel) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jam Mulai</th>
                                        <td>: {{ \Carbon\Carbon::parse($pendaftaran->jam_mulai)->format('H:i') }} WIB</td>
                                    </tr>
                                    <tr>
                                        <th>Jumlah Pertemuan</th>
                                        <td>: {{ $pendaftaran->jumlah_pertemuan }}x pertemuan</td>
                                    </tr>
                                    <tr>
                                        <th>Peserta dalam Kelas</th>
                                        <td>
                                            @php
                                                $jml = $pendaftaran->jumlah_siswa ?? 1;
                                                $anggota = $pendaftaran->nama_anggota ?? [];
                                            @endphp

                                            @if ($jml <= 1)
                                                : {{ $pendaftaran->nama_lengkap }} <span class="text-muted">(satu
                                                    siswa)</span>
                                            @else
                                                : {{ $jml }} siswa
                                                <ul class="mb-0 mt-1">
                                                    <li>{{ $pendaftaran->nama_lengkap }} <span class="text-muted">(Siswa
                                                            1)</span></li>
                                                    @foreach ($anggota as $idx => $nama)
                                                        <li>{{ $nama }} <span class="text-muted">(Siswa
                                                                {{ $idx + 2 }})</span></li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                {{-- ROW 2: DATA ORANG TUA / WALI --}}
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="section-card">
                            <div class="section-head">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="section-ic text-primary"><i class="bi bi-people"></i></span>
                                    <h5 class="mb-0 fw-bold">Data Orang Tua / Wali</h5>
                                </div>
                            </div>

                            <div class="section-body">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <th style="width: 40%">Nama Ayah</th>
                                        <td>: {{ $pendaftaran->nama_ayah ?: '---' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Pekerjaan Ayah</th>
                                        <td>: {{ $pendaftaran->pekerjaan_ayah ?: '---' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nama Ibu</th>
                                        <td>: {{ $pendaftaran->nama_ibu ?: '---' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Pekerjaan Ibu</th>
                                        <td>: {{ $pendaftaran->pekerjaan_ibu ?: '---' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nama Wali</th>
                                        <td>: {{ $pendaftaran->nama_wali ?: '---' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Pekerjaan Wali</th>
                                        <td>: {{ $pendaftaran->pekerjaan_wali ?: '---' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="section-card">
                            <div class="section-head">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="section-ic text-primary"><i class="bi bi-sticky"></i></span>
                                    <h5 class="mb-0 fw-bold">Catatan</h5>
                                </div>
                            </div>

                            <div class="section-body">
                                <p class="text-muted mb-1">
                                    • Status saat ini:
                                    <span
                                        class="badge
                                        @if ($pendaftaran->status === 'diterima') badge-success
                                        @elseif($pendaftaran->status === 'ditolak') badge-danger
                                        @else badge-warning @endif">
                                        {{ ucfirst($pendaftaran->status ?? 'pending') }}
                                    </span>
                                </p>
                                <p class="text-muted mb-1">
                                    • Pendaftaran dibuat pada:
                                    {{ $pendaftaran->created_at->format('d M Y H:i') }}
                                </p>
                                <p class="text-muted mb-0">
                                    • Terakhir diperbarui:
                                    {{ $pendaftaran->updated_at->format('d M Y H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ✨ FORM ATUR JADWAL BIMBEL --}}
                <hr class="my-4">

                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-2">
                    <div>
                        <h5 class="mb-1 fw-bold">Atur Jadwal Bimbel</h5>
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">
                            Jadwal yang disimpan di sini akan menggantikan jadwal pada bagian
                            <strong>Program & Jadwal Bimbel (Saat Ini)</strong> di atas.
                        </p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                <div class="section-card">
                    <div class="section-body">
                        <form action="{{ route('admin.konfirmasi-pendaftaran.updateJadwal', $pendaftaran) }}"
                            method="POST" class="row g-3">
                            @csrf

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Hari Bimbel</label>
                                <select name="hari_bimbel" class="form-control @error('hari_bimbel') is-invalid @enderror">
                                    <option value="">-- Pilih Hari --</option>
                                    @foreach (['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'] as $hari)
                                        <option value="{{ $hari }}"
                                            {{ old('hari_bimbel', $pendaftaran->hari_bimbel) === $hari ? 'selected' : '' }}>
                                            {{ ucfirst($hari) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('hari_bimbel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Jam Mulai</label>
                                <input type="time" name="jam_mulai"
                                    value="{{ old('jam_mulai', $pendaftaran->jam_mulai) }}"
                                    class="form-control @error('jam_mulai') is-invalid @enderror">
                                <small class="text-muted">
                                    Senin–Jumat 10.00–17.00, Sabtu 10.00–16.00
                                </small>
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save me-1"></i> Simpan Jadwal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- TOMBOL AKSI --}}
                <div class="d-flex justify-content-between mt-4 flex-wrap gap-2">
                    <a href="{{ route('admin.konfirmasi-pendaftaran.index') }}" class="btn btn-secondary">
                        &larr; Kembali
                    </a>

                    <div class="d-flex gap-2">
                        @if ($pendaftaran->status === 'pending')
                            <form action="{{ route('admin.konfirmasi-pendaftaran.reject', $pendaftaran) }}"
                                method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger"
                                    onclick="return confirm('Tolak pendaftaran ini?')">
                                    <i class="bi bi-x-circle me-1"></i> Tolak
                                </button>
                            </form>

                            <form action="{{ route('admin.konfirmasi-pendaftaran.approve', $pendaftaran) }}"
                                method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success"
                                    onclick="return confirm('Terima pendaftaran ini?')">
                                    <i class="bi bi-check-circle me-1"></i> Terima
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- STYLE TAMBAHAN (HANYA TAMPILAN) --}}
    <style>
        .rounded-16 {
            border-radius: 16px;
        }

        .icon-wrap {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(78, 115, 223, .12);
        }

        .section-card {
            border: 1px solid #e3e6f0;
            border-radius: 16px;
            background: #fff;
            overflow: hidden;
        }

        .section-head {
            padding: 14px 16px;
            background: #fbfcff;
            border-bottom: 1px solid #eef1fb;
        }

        .section-body {
            padding: 16px;
        }

        .section-ic {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(78, 115, 223, .10);
        }

        /* soft status */
        .badge-soft-success {
            background: #e7f9ee;
            color: #1cc88a;
            border: 1px solid #bfead0;
        }

        .badge-soft-danger {
            background: #fde8e8;
            color: #e74a3b;
            border: 1px solid #f7bcbc;
        }

        .badge-soft-warning {
            background: #fff4e5;
            color: #f6c23e;
            border: 1px solid #ffe1a8;
        }
    </style>
@endsection
