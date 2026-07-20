@extends('layouts.siswa')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <div class="container-xxl py-5 pembayaran-hero">
        <div class="container">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill px-3 py-2 mb-2 pembayaran-pill">
                        💳 Lengkapi data pembayaran untuk menyelesaikan pendaftaran
                    </span>
                    <h2 class="mb-2 pembayaran-title">Form Pembayaran</h2>
                    <div class="mt-2">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="tutorialPembayaran()">
                            📘 Tutorial Cara Pembayaran
                        </button>
                    </div>
                    <p class="text-muted mb-0 pembayaran-subtitle">
                        Silakan melakukan pembayaran untuk melanjutkan proses pendaftaran bimbel.
                    </p>
                </div>
            </div>

            {{-- Flash success --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show pembayaran-alert" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Error global --}}
            @if ($errors->any())
                <div class="alert alert-danger pembayaran-alert">
                    <strong>Ups!</strong> Ada beberapa data yang belum benar, silakan cek kembali.
                </div>
            @endif

            {{-- Ringkasan Pendaftaran --}}
            <div class="row mb-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm ringkasan-card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Ringkasan Pendaftaran</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Nama Siswa</small>
                                    <span class="fw-semibold">
                                        {{ $pendaftaran->nama_lengkap ?? auth()->user()->name }}
                                    </span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Kelas</small>
                                    <span class="fw-semibold">
                                        {{ $pendaftaran->kelas ?? '-' }}
                                    </span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Asal Sekolah</small>
                                    <span class="fw-semibold">
                                        {{ $pendaftaran->asal_sekolah ?? '-' }}
                                    </span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Program / Kategori</small>
                                    <span class="fw-semibold">
                                        {{ optional($pendaftaran->kategori)->nama ?? (optional($pendaftaran->kategori)->nama_kategori ?? '-') }}
                                    </span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Status Pendaftaran</small>
                                    <span
                                        class="badge badge-status
        @if ($pendaftaran->status === 'diterima') bg-success
        @elseif($pendaftaran->status === 'ditolak')
            bg-danger
        @else
            bg-warning text-dark @endif
    ">
                                        {{ ucfirst($pendaftaran->status ?? 'pending') }}
                                    </span>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Pembayaran --}}
            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm pembayaran-card">
                        <div class="card-body p-4 p-lg-5">
                            <h5 class="mb-3">Detail Pembayaran</h5>

                            <form action="{{ route('siswa.pembayaran.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                {{-- Pendaftaran --}}
                                <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaran->id }}">

                                <div class="mb-3">
                                    <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                    <select name="metode_pembayaran"
                                        class="form-select form-control-soft @error('metode_pembayaran') is-invalid @enderror"
                                        required>
                                        <option value="">-- Pilih Metode --</option>
                                        <option value="transfer_bank"
                                            {{ old('metode_pembayaran') == 'transfer_bank' ? 'selected' : '' }}>
                                            Transfer Bank
                                        </option>
                                        <option value="e_wallet"
                                            {{ old('metode_pembayaran') == 'e_wallet' ? 'selected' : '' }}>
                                            E-Wallet (OVO, Dana, Gopay, dll)
                                        </option>
                                        <option value="tunai" {{ old('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>
                                            Tunai
                                        </option>
                                    </select>
                                    @error('metode_pembayaran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jumlah Bayar <span class="text-danger">*</span></label>

                                    @php
                                        $namaKat =
                                            optional($pendaftaran->kategori)->nama_kategori ??
                                            (optional($pendaftaran->kategori)->nama ?? '');

                                        $tarifMap = [
                                            'Semi Private' => 300000,
                                            'Private' => 400000,
                                            'Group' => 600000,
                                        ];

                                        $biayaProgram = $tarifMap[$namaKat] ?? 0;
                                        $biayaPendaftaran = 200000;
                                        $totalBayar = $biayaProgram + $biayaPendaftaran;
                                    @endphp

                                    <input type="number" name="jumlah_bayar" id="jumlah_bayar"
                                        class="form-control form-control-soft @error('jumlah_bayar') is-invalid @enderror"
                                        value="{{ old('jumlah_bayar', $totalBayar) }}" readonly>

                                    <div class="pembayaran-breakdown small mt-2">
                                        <div>Program:
                                            <strong>{{ $namaKat ?: '–' }}</strong>
                                        </div>
                                        <div>Biaya Program:
                                            <strong>Rp {{ number_format($biayaProgram, 0, ',', '.') }}</strong>
                                        </div>
                                        <div>Biaya Pendaftaran:
                                            <strong>Rp {{ number_format($biayaPendaftaran, 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="total-text mt-1">
                                            Total Bayar:
                                            <span class="fw-bold">
                                                Rp {{ number_format($totalBayar, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    @error('jumlah_bayar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Upload Bukti Pembayaran
                                        <span class="text-danger">*</span></label>

                                    <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                                        class="form-control form-control-soft @error('bukti_pembayaran') is-invalid @enderror"
                                        accept=".jpg,.jpeg,.png,.pdf" required>

                                    @error('bukti_pembayaran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="text-muted">
                                        Format: JPG, JPEG, PNG, atau PDF.
                                    </small>

                                    <!-- PREVIEW GAMBAR -->
                                    <div class="mt-3">
                                        <img id="preview_bukti" style="max-width:200px; display:none; border-radius:10px;">
                                    </div>

                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary">
                                        &larr; Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-kirim-pembayaran">
                                        Kirim Pembayaran
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                {{-- Sisi kanan (info rekening) --}}
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="card border-0 shadow-sm info-card">
                        <div class="card-body">
                            <h6 class="mb-3">Informasi Pembayaran</h6>
                            <p class="mb-1"><strong>Bank BCA</strong></p>
                            <p class="mb-1">
                                No. Rekening:
                                <strong id="rekening">1234567890</strong>
                                <button type="button" class="btn btn-sm btn-outline-secondary ms-2"
                                    onclick="copyRekening()">
                                    Copy
                                </button>
                            </p>
                            <p class="mb-3">a.n <strong>Belajar Yuk Jambi</strong></p>
                            <p class="small text-muted mb-0">
                                Setelah transfer, upload bukti pembayaran pada formulir di sebelah.
                                Admin akan mengecek dan mengkonfirmasi pembayaran Anda.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection

@push('styles')
    <style>
        .pembayaran-hero {
            background: linear-gradient(180deg, #ffeef9 0%, #ffffff 45%, #f7f9ff 100%);
        }

        .pembayaran-title {
            color: #2f2450;
            font-weight: 700;
        }

        .pembayaran-subtitle {
            max-width: 520px;
            font-size: 0.95rem;
        }

        .pembayaran-pill {
            background: rgba(255, 111, 216, 0.16);
            color: #cc2c9b;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .pembayaran-alert {
            border-radius: 12px;
        }

        .ringkasan-card,
        .pembayaran-card,
        .info-card {
            border-radius: 18px;
        }

        .badge-status {
            border-radius: 999px;
            padding-inline: 0.8rem;
            font-size: 0.75rem;
        }

        .form-control-soft,
        .form-select.form-control-soft {
            border-radius: 10px;
            border-color: #e3e5f0;
            background-color: #fafbff;
        }

        .form-control-soft:focus,
        .form-select.form-control-soft:focus {
            border-color: #ff6fd8;
            box-shadow: 0 0 0 0.2rem rgba(255, 111, 216, 0.25);
        }

        .pembayaran-breakdown {
            background: #faf5ff;
            border-radius: 10px;
            padding: 0.6rem 0.75rem;
            color: #4b4763;
        }

        .pembayaran-breakdown .total-text {
            border-top: 1px dashed #e0d5ff;
            padding-top: 0.4rem;
            margin-top: 0.3rem;
        }

        .btn-kirim-pembayaran {
            background: linear-gradient(45deg, #ff6fd8, #3813c2);
            border: none;
            padding-inline: 1.8rem;
            border-radius: 999px;
            box-shadow: 0 10px 24px rgba(56, 19, 194, 0.25);
        }

        .btn-kirim-pembayaran:hover {
            filter: brightness(1.05);
        }

        @media (max-width: 767.98px) {
            .pembayaran-title {
                font-size: 1.5rem;
            }

            .pembayaran-hero {
                padding-top: 3rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // =============================
        // PREVIEW BUKTI PEMBAYARAN
        // =============================

        document.getElementById('bukti_pembayaran').addEventListener('change', function(e) {

            const file = e.target.files[0]

            if (!file) return

            const reader = new FileReader()

            reader.onload = function(event) {

                const preview = document.getElementById('preview_bukti')

                preview.src = event.target.result
                preview.style.display = 'block'

            }

            reader.readAsDataURL(file)

        })


        // =============================
        // COPY NOMOR REKENING
        // =============================

        function copyRekening() {

            const text = document.getElementById("rekening").innerText;

            if (navigator.clipboard) {

                navigator.clipboard.writeText(text).then(function() {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil disalin',
                        text: 'Nomor rekening berhasil disalin',
                        timer: 1500,
                        showConfirmButton: false
                    });

                });

            } else {

                // fallback untuk browser lama
                const textarea = document.createElement("textarea");
                textarea.value = text;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand("copy");
                document.body.removeChild(textarea);

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil disalin',
                    text: 'Nomor rekening berhasil disalin',
                    timer: 1500,
                    showConfirmButton: false
                });

            }

        }
        // =============================
        // TUTORIAL PEMBAYARAN
        // =============================

        function tutorialPembayaran() {

            Swal.fire({
                title: 'Tutorial Cara Melakukan Pembayaran',
                html: `
<div style="text-align:left">

<b>1️⃣ Cek Ringkasan Pendaftaran</b><br>
Pastikan nama siswa, kelas, dan program sudah benar.<br><br>

<b>2️⃣ Pilih Metode Pembayaran</b><br>
Pilih metode pembayaran seperti Transfer Bank, E-Wallet, atau Tunai.<br><br>

<b>3️⃣ Transfer Pembayaran</b><br>
Lakukan pembayaran sesuai jumlah yang tertera pada bagian <b>Total Bayar</b> ke rekening yang tersedia.<br><br>

<b>4️⃣ Simpan Bukti Transfer</b><br>
Setelah pembayaran berhasil, simpan bukti transaksi dari aplikasi bank atau e-wallet.<br><br>

<b>5️⃣ Upload Bukti Pembayaran</b><br>
Upload bukti pembayaran dalam format JPG, PNG, atau PDF.<br><br>

<b>6️⃣ Kirim Pembayaran</b><br>
Klik tombol <b>Kirim Pembayaran</b> untuk mengirim bukti pembayaran ke admin.<br><br>

<b>7️⃣ Menunggu Verifikasi</b><br>
Admin akan memverifikasi pembayaran Anda sebelum pendaftaran diproses.

</div>
`,
                icon: 'info',
                confirmButtonText: 'Saya Mengerti',
                confirmButtonColor: '#ff6fd8',
                width: 520
            })

        }
    </script>
@endpush
