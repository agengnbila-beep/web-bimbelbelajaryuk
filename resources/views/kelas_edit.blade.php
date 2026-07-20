@extends('layouts.admin')
@section('title', 'Belajar Yuk Jambi')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-xxl-10">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h3 mb-1 text-gray-800 kelas-title">Edit Kelas</h1>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary-subtle text-primary border shadow-sm px-3 py-2 rounded-pill">
                            <i class="bi bi-journal-code me-1"></i>
                            Kode Kelas : {{ $kelas->kode_kelas }}
                        </span>

                    </div>
                </div>

                {{-- Error validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-4">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i> Ada kesalahan input
                        </div>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    // ====== AMBIL MAPEL TERPILIH (ANTI ERROR) ======
                    $selectedMapel = old('mapel');

                    if ($selectedMapel === null) {
                        $raw = $kelas->mapel;

                        if (is_array($raw)) {
                            $selectedMapel = $raw;
                        } elseif (is_string($raw) && trim($raw) !== '') {
                            $rawTrim = trim($raw);
                            $decoded = json_decode($rawTrim, true);

                            if (is_array($decoded)) {
                                $selectedMapel = $decoded;
                            } else {
                                if (str_contains($rawTrim, ',')) {
                                    $selectedMapel = array_map('trim', explode(',', $rawTrim));
                                } else {
                                    $selectedMapel = [trim($rawTrim)];
                                }
                            }
                        } else {
                            $selectedMapel = [];
                        }
                    }

                    if (!is_array($selectedMapel)) {
                        $selectedMapel = [];
                    }
                    $selectedMapel = array_values(array_filter(array_map('trim', $selectedMapel)));

                    $mapelOptions = ['Math', 'English', 'Science', 'Calistung'];

                    // jam mulai untuk input time (HH:MM)
                    $jamMulai = old('jam_mulai', $kelas->jam_mulai ?? '');
                    if (!empty($jamMulai)) {
                        $jamMulai = substr($jamMulai, 0, 5);
                    }
                @endphp

                <form action="{{ route('admin.kelas.update', $kelas->idkelas) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        {{-- SECTION: Info Kelas --}}
                        <div class="col-12 col-lg-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center"
                                            style="width:38px;height:38px;">
                                            <i class="bi bi-building"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold">Informasi Kelas</div>
                                            <div class="text-muted small">❗Kategori, kode kelas, dan mapel tidak bisa diubah
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body px-4 pb-4">
                                    {{-- Kategori Kelas (Readonly) --}}
                                    <div class="mb-3">
                                        <label for="kategori_id" class="form-label fw-semibold">Kategori Kelas</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-tags"></i></span>
                                            <select id="kategori_id" class="form-select bg-light" disabled>
                                                @foreach ($kategori as $kat)
                                                    <option value="{{ $kat->id }}"
                                                        {{ $kelas->kategori_id == $kat->id ? 'selected' : '' }}>
                                                        {{ $kat->nama_kategori ?? $kat->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input type="hidden" name="kategori_id" value="{{ $kelas->kategori_id }}">
                                    </div>

                                    {{-- Kode Kelas (Readonly) --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Kode Kelas</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-upc-scan"></i></span>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ $kelas->kode_kelas }}" readonly>
                                        </div>
                                        <input type="hidden" name="kode_kelas" value="{{ $kelas->kode_kelas }}">
                                    </div>

                                    {{-- Mapel --}}
                                    <div class="mb-0">
                                        <label class="form-label fw-semibold d-block mb-2">Mapel</label>

                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($mapelOptions as $m)
                                                @php
                                                    $isChecked = in_array($m, $selectedMapel, true);
                                                @endphp
                                                <div class="form-check p-0 m-0">
                                                    <input class="form-check-input d-none" type="checkbox" name="mapel[]"
                                                        id="mapel_{{ $m }}" value="{{ $m }}"
                                                        {{ $isChecked ? 'checked' : '' }}>

                                                    <label for="mapel_{{ $m }}"
                                                        class="border rounded-pill px-3 py-2 small d-inline-flex align-items-center gap-2 shadow-sm"
                                                        style="cursor:pointer; user-select:none;
                                                    background: {{ $isChecked ? 'rgba(13,110,253,.08)' : '#fff' }};">
                                                        <i class="bi bi-book"></i>
                                                        <span class="fw-semibold">{{ $m }}</span>
                                                        @if ($isChecked)
                                                            <i class="bi bi-check-circle-fill text-primary"></i>
                                                        @else
                                                            <span class="text-muted"><i class="bi bi-circle"></i></span>
                                                        @endif
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>

                                        @error('mapel')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                        @error('mapel.*')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- SECTION: Jadwal  --}}
                        <div class="col-12 col-lg-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-header bg-white border-0 pt-4 px-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center"
                                            style="width:38px;height:38px;">
                                            <i class="bi bi-calendar2-week"></i>
                                        </span>
                                        <div>
                                            <div class="fw-bold">Jadwal Bimbel </div>
                                            <div class="text-muted small">Atur hari, jam, pertemuan, dan durasi</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body px-4 pb-4">
                                    <div class="row g-3">
                                        {{-- Hari Bimbel --}}
                                        <div class="col-12">
                                            <label for="hari_bimbel" class="form-label fw-semibold">Hari Bimbel</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i
                                                        class="bi bi-calendar-event"></i></span>
                                                <input type="text" name="hari_bimbel" id="hari_bimbel"
                                                    class="form-control @error('hari_bimbel') is-invalid @enderror"
                                                    value="{{ old('hari_bimbel', $kelas->hari_bimbel ?? '') }}"
                                                    placeholder="contoh: rabu">
                                                @error('hari_bimbel')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Jam Mulai --}}
                                        <div class="col-12">
                                            <label for="jam_mulai" class="form-label fw-semibold">Jam Mulai</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="bi bi-clock"></i></span>
                                                <input type="time" name="jam_mulai" id="jam_mulai"
                                                    class="form-control @error('jam_mulai') is-invalid @enderror"
                                                    value="{{ $jamMulai }}">
                                                @error('jam_mulai')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Jumlah Pertemuan --}}
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Jumlah Pertemuan</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="bi bi-123"></i></span>
                                                <input type="number" name="jumlah_pertemuan"
                                                    class="form-control @error('jumlah_pertemuan') is-invalid @enderror"
                                                    value="{{ old('jumlah_pertemuan', $kelas->jumlah_pertemuan) }}"
                                                    required min="1">
                                                @error('jumlah_pertemuan')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Durasi --}}
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Durasi</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i
                                                        class="bi bi-hourglass-split"></i></span>
                                                <input type="text" name="durasi"
                                                    class="form-control @error('durasi') is-invalid @enderror"
                                                    value="{{ old('durasi', $kelas->durasi) }}" required>
                                                @error('durasi')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    {{-- SECTION: Daftar Siswa --}}
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="fw-bold">
                                            <i class="bi bi-people me-1"></i> Daftar Nama Siswa
                                        </div>
                                        <span class="badge bg-white text-dark border shadow-sm rounded-pill">
                                            {{ $kelas->siswas->count() }} siswa
                                        </span>
                                    </div>

                                    @if ($kelas->siswas->isEmpty())
                                        <div class="text-muted small">Belum ada siswa dalam kelas ini.</div>
                                    @else
                                        <div class="list-group list-group-flush border rounded-4 overflow-hidden">
                                            @foreach ($kelas->siswas as $siswa)
                                                <div
                                                    class="list-group-item d-flex align-items-center justify-content-between">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span
                                                            class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center"
                                                            style="width:34px;height:34px;">
                                                            <i class="bi bi-person"></i>
                                                        </span>
                                                        <span class="fw-semibold">{{ $siswa->nama_lengkap }}</span>
                                                    </div>
                                                    <span class="text-muted small"><i
                                                            class="bi bi-check2-circle"></i></span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="bi bi-save2 me-1"></i> Update
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .kelas-title {
            font-weight: 800;
            letter-spacing: -.3px;
        }
    </style>
@endpush
