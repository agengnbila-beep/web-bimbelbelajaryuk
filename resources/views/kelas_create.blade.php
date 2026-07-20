@extends('layouts.admin')
@section('title', 'Belajar Yuk Jambi')
@section('content')
    <div class="mx-auto" style="max-width: 90%;">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Tambah Kelas</h5>

                <form action="{{ route('admin.kelas.store') }}" method="POST">
                    @csrf

                    {{-- Kategori Kelas --}}
                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">Kategori Kelas</label>
                        <select name="kategori_id" id="kategori_id"
                            class="form-control @error('kategori_id') is-invalid @enderror">
                            <option value="">-- Pilih Kategori Kelas --</option>
                            @foreach ($kategori as $k)
                                <option value="{{ $k->id }}" data-harga="{{ $k->harga }}"
                                    {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kode Kelas --}}
                    <div class="mb-3">
                        <label for="kode_kelas" class="form-label">Kode Kelas</label>
                        <input type="text" name="kode_kelas" id="kode_kelas"
                            class="form-control @error('kode_kelas') is-invalid @enderror" value="{{ old('kode_kelas') }}"
                            readonly>
                        @error('kode_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Biaya kelas otomatis dari kategori --}}
                    <div class="mb-3">
                        <label class="form-label">Biaya (Rp)</label>
                        <input type="number" name="biaya" id="biaya" class="form-control" readonly>
                    </div>


                    {{-- Biaya pendaftaran --}}
                    <div class="mb-3">
                        <label class="form-label">Biaya Pendaftaran (Rp)</label>
                        <input type="number" name="biaya_pendaftaran" class="form-control"
                            value="{{ old('biaya_pendaftaran', 200000) }}">
                    </div>


                    {{-- mapel --}}
                    <div class="mb-3">
                        <label class="form-label d-block">Mapel</label>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input mapel-checkbox" type="checkbox" name="mapel[]" value="Math"
                                id="mapel_math">
                            <label class="form-check-label" for="mapel_math">Math</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input mapel-checkbox" type="checkbox" name="mapel[]" value="English"
                                id="mapel_english">
                            <label class="form-check-label" for="mapel_english">English</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input mapel-checkbox" type="checkbox" name="mapel[]" value="Science"
                                id="mapel_science">
                            <label class="form-check-label" for="mapel_science">Science</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input mapel-checkbox" type="checkbox" name="mapel[]" value="Calistung"
                                id="mapel_calistung">
                            <label class="form-check-label" for="mapel_calistung">Calistung</label>
                        </div>
                    </div>


                    {{-- pertemuan --}}
                    <div class="mb-3">
                        <label class="form-label">Jumlah Pertemuan</label>
                        <input type="number" name="jumlah_pertemuan" class="form-control"
                            value="{{ old('jumlah_pertemuan', 10) }}">
                    </div>

                    <div class="mb-3">
                        <label for="hari_bimbel" class="form-label">Hari Bimbel</label>
                        <input type="text" name="hari_bimbel" id="hari_bimbel"
                            value="{{ old('hari_bimbel', $kelas->hari_bimbel ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="jam_mulai" class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="jam_mulai"
                            value="{{ old('jam_mulai', $kelas->jam_mulai ?? '') }}" class="form-control">
                    </div>


                    {{-- Durasi bimbel --}}
                    <div class="mb-3">
                        <label class="form-label">Durasi</label>
                        <input type="text" name="durasi" class="form-control" value="{{ old('durasi', '1 jam') }}">
                    </div>

                    {{-- Pilih Siswa (opsional, bisa lebih dari satu) --}}
                    {{-- Pilih Siswa --}}
                    <select name="siswa_ids[]" id="siswa_ids" class="form-control" multiple>
                        @foreach ($siswas as $siswa)
                            <option value="{{ $siswa->id }}"
                                {{ in_array($siswa->id, $selectedSiswaIds ?? []) ? 'selected' : '' }}>
                                {{ $siswa->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>



                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const selectKategori = document.getElementById('kategori_id');
                const inputBiaya = document.getElementById('biaya');
                const checkboxMapel = document.querySelectorAll('.mapel-checkbox');

                function hitungBiaya() {
                    const opt = selectKategori.options[selectKategori.selectedIndex];
                    const base = opt ? parseInt(opt.getAttribute('data-harga') || 0) : 0;

                    let jumlahMapel = 0;
                    checkboxMapel.forEach(cb => {
                        if (cb.checked) jumlahMapel++;
                    });

                    const ekstra = jumlahMapel > 1 ? (jumlahMapel - 1) * tambahanPerMapel : 0;
                    const total = base + ekstra;

                    inputBiaya.value = total > 0 ? total : '';
                }

                selectKategori.addEventListener('change', hitungBiaya);
                checkboxMapel.forEach(cb => cb.addEventListener('change', hitungBiaya));

                // jalankan sekali saat pertama load
                hitungBiaya();
            });
        </script>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const selectKategori = document.getElementById('kategori_id');
                    const kodeInput = document.getElementById('kode_kelas');

                    function generateKode() {
                        const kategoriId = selectKategori.value;

                        if (!kategoriId) {
                            kodeInput.value = '';
                            return;
                        }

                        fetch("{{ route('admin.kelas.generateKode') }}?kategori_id=" + kategoriId)
                            .then(response => response.json())
                            .then(data => {
                                kodeInput.value = data.kode_kelas || '';
                            })
                            .catch(err => {
                                console.error(err);
                                kodeInput.value = '';
                            });
                    }

                    // Saat kategori diganti
                    selectKategori.addEventListener('change', generateKode);

                    // Kalau halaman dibuka dengan old('kategori_id'), panggil sekali
                    if (selectKategori.value) {
                        generateKode();
                    }
                });
            </script>
        @endpush
    @endsection
