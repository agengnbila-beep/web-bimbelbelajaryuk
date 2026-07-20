@extends('layouts.admin')
@section('title', 'Belajar Yuk Jambi')
@section('content')
    <div class="container py-4" style="max-width: 980px;">

        {{-- Header --}}
        <div class="d-flex align-items-start justify-content-between mb-3">
            <div>
                <h1 class="h3 mb-1 text-gray-800 kategori-title">Edit Kategori Kelas</h1>
                <div class="text-muted">Perbarui data kategori kelas sesuai kebutuhan bimbel.</div>
            </div>


        </div>

        {{-- Alert Error Global --}}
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

                <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Nama Kategori --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_kategori"
                            class="form-control form-control-lg @error('nama_kategori') is-invalid @enderror"
                            value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>
                        @error('nama_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga (per bulan)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white">Rp</span>
                            <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
                                value="{{ old('harga', $kategori->harga) }}" min="0" step="1000" required>
                        </div>
                        <small class="text-muted">Isi tanpa titik, contoh: 400000</small>
                        @error('harga')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="5"
                            placeholder="Tulis satu poin per baris, contoh:
1 sampai 2 siswa
10x pertemuan dalam bulan
Proses belajar dilakukan di rumah
Durasi belajar 1 jam/pertemuan">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fa fa-check me-2"></i>Update
                        </button>
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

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
