@extends('layouts.admin')
@section('title', 'Belajar Yuk Jambi')
@section('content')
    <div class="container py-4" style="max-width: 980px;">

        {{-- Header --}}
        <div class="d-flex align-items-start justify-content-between mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 kategori-title">Tambah Kategori Kelas</h1>
                <div class="text-muted">Isi data kategori kelas untuk ditampilkan pada kategori bimbel.</div>
            </div>
        </div>

        {{-- Alert Error --}}
        @if ($errors->any())
            <div class="alert alert-danger d-flex gap-2 align-items-start">
                <i class="fa fa-exclamation-triangle mt-1"></i>
                <div>
                    <div class="fw-semibold mb-1">Data belum valid.</div>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body p-4 p-md-5">

                <form action="{{ route('admin.kategori.store') }}" method="POST" novalidate>
                    @csrf

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kategori"
                            class="form-control form-control-lg @error('nama_kategori') is-invalid @enderror"
                            value="{{ old('nama_kategori') }}" placeholder="Contoh: Private / Semi Private / Group"
                            required>
                        @error('nama_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="5"
                            placeholder="Tulis satu poin per baris. Contoh:
1–2 siswa
Durasi 90 menit/sesi
Pertemuan 8x/bulan">{{ old('deskripsi') }}</textarea>

                        <div class="form-text">
                            Tips: Gunakan poin per baris agar lebih mudah dibaca siswa.
                        </div>

                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Harga</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white">Rp</span>
                            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                value="{{ old('harga') }}" placeholder="Contoh: 300000" min="0">
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Isi angka tanpa titik/koma.</div>
                    </div>

                    {{-- Action --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa fa-save me-2"></i> Simpan
                        </button>
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

    {{-- Style kecil biar terlihat lebih “soft” --}}
    <style>
        .form-control,
        .input-group-text {
            border-radius: 12px !important;
        }

        .btn {
            border-radius: 12px;
            font-weight: 600;
        }

        .kategori-title {
            font-weight: 800;
            letter-spacing: -.3px;
        }
    </style>
@endsection
