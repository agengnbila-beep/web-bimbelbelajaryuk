@extends('layouts.siswa')
@section('title', 'Belajar Yuk Jambi')
@section('content')
    <div class="container py-4" style="max-width: 860px;">

        {{-- Header halaman --}}
        <div class="page-hero mb-4">
            <div class="d-flex align-items-start align-items-md-center justify-content-between gap-3 flex-wrap">
                <div>
                    <h3 class="mb-1 fw-bold text-white">Edit Profil</h3>
                    <div class="text-white-50">Perbarui nama dan foto profil akun kamu.</div>
                </div>
                <div class="badge hero-badge">
                    <i class="fa fa-shield-alt me-2"></i> Aman & tersimpan
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 shadow-sm border-0" style="border-radius: 14px;">
                <i class="fa fa-check-circle"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger shadow-sm border-0" style="border-radius: 14px;">
                <div class="fw-semibold mb-2">Terjadi kesalahan:</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card border-0 shadow-soft" style="border-radius: 18px;">
            <div class="card-body p-4 p-md-5">

                <form method="POST" action="{{ route('siswa.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Header profil (avatar + info singkat) --}}
                    <div class="profile-head d-flex align-items-center gap-3 gap-md-4 mb-4">
                        <div class="position-relative" style="width:96px;height:96px;">
                            <div class="avatar-ring">
                                <img src="{{ $user->photo ? asset('storage/' . $user->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                                    alt="Foto Profil" class="avatar-img">
                            </div>
                            <span class="avatar-dot" title="Online"></span>
                        </div>

                        <div class="flex-grow-1">
                            <div class="fw-bold" style="font-size: 1.08rem;">{{ $user->name }}</div>
                            <div class="text-muted">{{ $user->email }}</div>
                            <div class="small text-muted mt-1">Format: JPG/PNG/WEBP (maks 2MB)</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama</label>
                        <div class="input-group input-group-modern">
                            <span class="input-group-text bg-white">
                                <i class="fa fa-user text-muted"></i>
                            </span>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                                required>
                        </div>
                    </div>

                    {{-- Upload foto --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto Profil</label>

                        <div class="upload-box">
                            <input type="file" name="photo" class="form-control file-input" accept="image/*">
                            <div class="upload-hint">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa fa-cloud-upload-alt"></i>
                                    <div class="fw-semibold">Pilih foto profil</div>
                                </div>
                                <div class="small text-muted mt-1">
                                    Disarankan foto persegi agar hasilnya rapi di avatar.
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol aksi --}}
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-primary px-4 btn-glow">
                            <i class="fa fa-save me-2"></i> Simpan
                        </button>

                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4 btn-soft">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- CSS kecil biar makin cantik --}}
    <style>
        :root {
            /* Palet utama */
            --primary-1: #2f80ed;
            --primary-2: #6a5af9;
            --primary-3: #9b51e0;

            /* Background & surface yang senada (lavender soft) */
            --page-bg: #f6f3ff;
            --card-bg: #ffffff;
            --card-tint: rgba(155, 81, 224, .06);
            /* aksen ungu tipis */
            --line: rgba(106, 90, 249, .18);

            --text: #0f172a;
            --muted: #64748b;

            --soft-shadow: 0 12px 30px rgba(16, 24, 40, .08);
            --soft-shadow-2: 0 8px 22px rgba(16, 24, 40, .10);
            --radius-14: 14px;
            --radius-16: 16px;
            --radius-18: 18px;
        }

        /* Optional kalau mau background halaman ikut lembut */
        body {
            background: var(--page-bg);
            color: var(--text);
        }

        /* Hero header tetap, tapi pakai variabel */
        .page-hero {
            border-radius: 18px;
            padding: 22px;
            background:
                radial-gradient(1200px circle at 20% 10%, rgba(255, 255, 255, .22), transparent 45%),
                linear-gradient(135deg, var(--primary-1) 0%, var(--primary-2) 55%, var(--primary-3) 100%);
            box-shadow: var(--soft-shadow);
            position: relative;
            overflow: hidden;
        }

        .page-hero::after {
            content: "";
            position: absolute;
            right: -70px;
            top: -70px;
            width: 220px;
            height: 220px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .14);
            filter: blur(1px);
        }

        .hero-badge {
            background: rgba(255, 255, 255, .18);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .25);
            padding: 10px 14px;
            border-radius: 999px;
            font-weight: 600;
            backdrop-filter: blur(6px);
        }

        /* Card dibuat netral + aksen ungu tipis supaya senada */
        .shadow-soft {
            box-shadow: var(--soft-shadow);
        }

        .card {
            background: linear-gradient(180deg, var(--card-bg) 0%, var(--card-tint) 140%);
            border: 1px solid rgba(106, 90, 249, .10);
        }

        /* Avatar ring sudah senada */
        .avatar-ring {
            width: 96px;
            height: 96px;
            border-radius: 999px;
            padding: 4px;
            background: linear-gradient(135deg, var(--primary-1), var(--primary-3));
            box-shadow: var(--soft-shadow-2);
        }

        .avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 999px;
            object-fit: cover;
            border: 4px solid #fff;
            display: block;
        }

        .avatar-dot {
            position: absolute;
            right: 8px;
            bottom: 8px;
            width: 14px;
            height: 14px;
            border-radius: 999px;
            background: #22c55e;
            border: 3px solid #fff;
            box-shadow: 0 6px 14px rgba(34, 197, 94, .35);
        }

        /* Inputs */
        .form-control,
        .input-group-text {
            border-radius: 12px;
            border-color: var(--line);
        }

        .input-group-modern .input-group-text {
            border-right: 0;
            padding-left: 14px;
            padding-right: 14px;
            background: #fff;
        }

        .input-group-modern .form-control {
            border-left: 0;
            padding: 12px 14px;
            background: #fff;
        }

        .input-group-modern:focus-within .input-group-text,
        .input-group-modern:focus-within .form-control {
            border-color: rgba(106, 90, 249, .55);
            box-shadow: 0 0 0 .22rem rgba(106, 90, 249, .14);
        }

        /* Upload area senada */
        .upload-box {
            position: relative;
            border: 1.5px dashed rgba(106, 90, 249, .35);
            border-radius: var(--radius-16);
            padding: 14px;
            background: rgba(106, 90, 249, .04);
            transition: .2s ease;
        }

        .upload-box:hover {
            border-color: rgba(155, 81, 224, .55);
            background: rgba(155, 81, 224, .06);
        }

        .upload-box .file-input {
            padding: 12px 14px;
            border-radius: 12px;
            background: #fff;
        }

        .upload-hint {
            margin-top: 10px;
            color: var(--text);
        }

        /* Buttons: bikin primary ngikut gradient header biar match */
        .btn {
            border-radius: 12px;
            font-weight: 650;
            padding-top: 11px;
            padding-bottom: 11px;
        }

        .btn-primary {
            border: 0;
            background: linear-gradient(135deg, var(--primary-2), var(--primary-3));
        }

        .btn-primary:hover {
            filter: brightness(1.02);
        }

        .btn-glow {
            box-shadow: 0 10px 24px rgba(106, 90, 249, .22);
            transition: .18s ease;
        }

        .btn-glow:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(155, 81, 224, .26);
        }

        .btn-outline-secondary {
            border-color: rgba(106, 90, 249, .28);
            color: rgba(106, 90, 249, .95);
        }

        .btn-outline-secondary:hover {
            background: rgba(106, 90, 249, .08);
            border-color: rgba(106, 90, 249, .35);
            color: rgba(106, 90, 249, 1);
        }

        .btn-soft {
            background: rgba(106, 90, 249, .04);
        }

        /* Divider */
        hr {
            opacity: .08;
        }

        @media (max-width: 576px) {
            .page-hero {
                padding: 18px;
            }

            .card-body {
                padding: 22px !important;
            }
        }
    </style>
@endsection
