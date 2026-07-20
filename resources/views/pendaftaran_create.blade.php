@extends('layouts.siswa')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    <section class="pendaftaran-hero py-5">
        <div class="container">

            {{-- HEADER --}}
            <div class="row mb-4 ">

                <div class="col-lg-8">
                    <span class="badge rounded-pill px-3 py-2 mb-2 pendaftar-pill">
                        ✏️ Isi data pendaftaran dengan lengkap ya
                    </span>
                    <h2 class="mb-2 pendaftar-title">Form Pendaftaran Bimbel <button type="button"
                            class="btn btn-sm btn-tutorial ms-2" onclick="showTutorial()">
                            📘 Tutorial
                        </button></h2>
                    <p class="text-muted mb-0 pendaftar-subtitle">
                        Silakan lengkapi data diri di bawah ini. Setelah dikirim, status pendaftaran
                        akan menjadi <span class="fw-semibold">pending</span> dan menunggu konfirmasi admin.
                    </p>
                </div>
            </div>

            {{-- FLASH SUCCESS --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- ERROR GLOBAL --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Ups!</strong> Ada beberapa data yang belum benar, silakan cek kembali formulir di bawah.
                </div>
            @endif

            {{-- KARTU FORM --}}
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm pendaftar-card">
                        <div class="card-body p-4 p-lg-5">

                            <form action="{{ route('siswa.pendaftaran.store') }}" method="POST" novalidate>
                                @csrf

                                {{-- ===== DATA SISWA ===== --}}
                                <div class="form-section mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h5 class="mb-1 section-title">Data Siswa</h5>
                                            <p class="text-muted small mb-0">
                                                Isi identitas siswa yang akan mengikuti bimbel.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nama Lengkap <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="nama_lengkap"
                                                class="form-control form-control-soft @error('nama_lengkap') is-invalid @enderror"
                                                value="{{ old('nama_lengkap', auth()->user()->name ?? '') }}" required
                                                autofocus>
                                            @error('nama_lengkap')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Tempat, Tanggal Lahir <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="ttl"
                                                class="form-control form-control-soft @error('ttl') is-invalid @enderror"
                                                value="{{ old('ttl') }}" placeholder="Garut, 01 Januari 2010" required>
                                            @error('ttl')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                                        <textarea name="alamat" class="form-control form-control-soft @error('alamat') is-invalid @enderror" rows="3"
                                            required>{{ old('alamat') }}</textarea>
                                        @error('alamat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        {{-- Jenjang --}}
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Jenjang <span class="text-danger">*</span></label>
                                            <select name="jenjang" id="jenjang"
                                                class="form-select form-control-soft @error('jenjang') is-invalid @enderror"
                                                required>
                                                <option value="">-- Pilih Jenjang --</option>
                                                <option value="PreSchool"
                                                    {{ old('jenjang') == 'PreSchool' ? 'selected' : '' }}>
                                                    PreSchool</option>
                                                <option value="SD" {{ old('jenjang') == 'SD' ? 'selected' : '' }}>SD
                                                </option>
                                                <option value="SMP" {{ old('jenjang') == 'SMP' ? 'selected' : '' }}>SMP
                                                </option>
                                                <option value="SMA" {{ old('jenjang') == 'SMA' ? 'selected' : '' }}>SMA
                                                </option>
                                            </select>
                                            @error('jenjang')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Kelas --}}
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                            <select name="kelas" id="kelas"
                                                class="form-select form-control-soft @error('kelas') is-invalid @enderror"
                                                required>
                                                <option value="">-- Pilih Kelas --</option>
                                            </select>
                                            @error('kelas')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Asal Sekolah --}}
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Asal Sekolah <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="asal_sekolah"
                                                class="form-control form-control-soft @error('asal_sekolah') is-invalid @enderror"
                                                value="{{ old('asal_sekolah') }}" required>
                                            @error('asal_sekolah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- No HP --}}
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">No. HP <span class="text-danger">*</span></label>
                                            <input type="text" name="no_hp"
                                                class="form-control form-control-soft @error('no_hp') is-invalid @enderror"
                                                value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
                                            @error('no_hp')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- ===== KATEGORI & MAPEL ===== --}}
                                <div class="form-section mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h5 class="mb-1 section-title">Program & Mata Pelajaran</h5>
                                            <p class="text-muted small mb-0">
                                                Pilih jenis kelas dan mata pelajaran yang ingin diikuti.
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Mata Pelajaran --}}
                                    <div class="form-group mt-3">
                                        <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                                        <div class="d-flex flex-wrap">
                                            @php
                                                $mapels = [
                                                    'math' => 'Math',
                                                    'english' => 'English',
                                                    'science' => 'Science',
                                                    'calistung' => 'Calistung',
                                                ];
                                                $oldMapel = old('mata_pelajaran', []);
                                            @endphp

                                            @foreach ($mapels as $key => $label)
                                                <div class="form-check me-3 mb-2">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="mata_pelajaran[]" id="mapel_{{ $key }}"
                                                        value="{{ $key }}"
                                                        {{ in_array($key, (array) $oldMapel) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="mapel_{{ $key }}">
                                                        {{ $label }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>

                                        @error('mata_pelajaran')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- Kategori Program --}}
                                    <div class="mb-3">
                                        <label class="form-label">Kategori Program <span
                                                class="text-danger">*</span></label>
                                        <select name="kategori_id" id="kategori_program"
                                            class="form-select form-control-soft @error('kategori_id') is-invalid @enderror"
                                            required>
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($kategoris as $kategori)
                                                @php
                                                    $namaKategori =
                                                        $kategori->nama ??
                                                        ($kategori->nama_kategori ?? 'Kategori ' . $kategori->id);
                                                @endphp
                                                <option value="{{ $kategori->id }}" data-nama="{{ $namaKategori }}"
                                                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                    {{ $namaKategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Peserta dalam kelas --}}
                                    <div id="multi-siswa-section" class="mb-3 d-none">
                                        <h6 class="mb-1">Peserta dalam Kelas</h6>
                                        <p class="text-muted small mb-2" id="keterangan_jumlah"></p>

                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label id="label_jumlah_siswa" class="form-label" for="jumlah_siswa">
                                                    Jumlah Siswa
                                                </label>
                                                <input type="number" name="jumlah_siswa" id="jumlah_siswa"
                                                    class="form-control form-control-soft @error('jumlah_siswa') is-invalid @enderror"
                                                    value="{{ old('jumlah_siswa', 1) }}" placeholder="Isi jumlah siswa">
                                                @error('jumlah_siswa')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <p class="text-muted small mb-1">
                                            Catatan: <strong>Nama Lengkap</strong> di atas dianggap sebagai
                                            <strong>Siswa 1</strong>. Kolom di bawah ini untuk siswa ke-2 dan seterusnya.
                                        </p>

                                        <div id="list-nama-siswa">
                                            {{-- Diisi otomatis lewat JS --}}
                                        </div>
                                    </div>
                                </div>

                                {{-- ===== JADWAL BIMBEL ===== --}}
                                <div class="form-section mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h5 class="mb-1 section-title">Jadwal Bimbel</h5>
                                            <p class="text-muted small mb-0">
                                                Sesuaikan hari dan jam belajar dengan waktu luangmu.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        {{-- Hari Bimbel --}}
                                        <div class="col-md-4 mb-3">
                                            <label for="hari_bimbel" class="form-label">Hari Bimbel
                                                <span class="text-danger">*</span></label>
                                            <select name="hari_bimbel" id="hari_bimbel"
                                                class="form-select form-control-soft @error('hari_bimbel') is-invalid @enderror"
                                                required>
                                                <option value="">-- Pilih Hari --</option>
                                                <option value="senin"
                                                    {{ old('hari_bimbel') == 'senin' ? 'selected' : '' }}>
                                                    Senin</option>
                                                <option value="selasa"
                                                    {{ old('hari_bimbel') == 'selasa' ? 'selected' : '' }}>
                                                    Selasa</option>
                                                <option value="rabu"
                                                    {{ old('hari_bimbel') == 'rabu' ? 'selected' : '' }}>
                                                    Rabu</option>
                                                <option value="kamis"
                                                    {{ old('hari_bimbel') == 'kamis' ? 'selected' : '' }}>
                                                    Kamis</option>
                                                <option value="jumat"
                                                    {{ old('hari_bimbel') == 'jumat' ? 'selected' : '' }}>
                                                    Jumat</option>
                                                <option value="sabtu"
                                                    {{ old('hari_bimbel') == 'sabtu' ? 'selected' : '' }}>
                                                    Sabtu</option>
                                            </select>
                                            @error('hari_bimbel')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Jam Mulai --}}
                                        <div class="col-md-4 mb-3">
                                            <label for="jam_mulai" class="form-label">Jam Mulai
                                                <span class="text-danger">*</span></label>
                                            <input type="time" name="jam_mulai" id="jam_mulai"
                                                value="{{ old('jam_mulai') }}"
                                                class="form-control form-control-soft @error('jam_mulai') is-invalid @enderror"
                                                required>

                                            <small class="text-muted d-block mt-1">
                                                • Senin–Jumat: 10.00–17.00 <br>
                                                • Sabtu: 10.00–16.00 (durasi 1 jam)
                                            </small>

                                            @error('jam_mulai')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>



                                    {{-- data lama untuk di-repopulate oleh JS --}}
                                    <div id="old-data" style="display:none" data-old-jumlah="{{ old('jumlah_siswa') }}"
                                        data-old-nama='@json(old('nama_anggota', []))'></div>
                                </div>

                                {{-- ===== DATA ORANG TUA / WALI ===== --}}
                                <div class="form-section mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <h5 class="mb-1 section-title">Data Orang Tua / Wali</h5>
                                            <p class="text-muted small mb-0">
                                                Boleh dikosongkan, tapi akan membantu admin saat konfirmasi data.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Nama Ayah</label>
                                            <input type="text" name="nama_ayah"
                                                class="form-control form-control-soft @error('nama_ayah') is-invalid @enderror"
                                                value="{{ old('nama_ayah') }}">
                                            @error('nama_ayah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Nama Ibu</label>
                                            <input type="text" name="nama_ibu"
                                                class="form-control form-control-soft @error('nama_ibu') is-invalid @enderror"
                                                value="{{ old('nama_ibu') }}">
                                            @error('nama_ibu')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Nama Wali (jika ada)</label>
                                            <input type="text" name="nama_wali"
                                                class="form-control form-control-soft @error('nama_wali') is-invalid @enderror"
                                                value="{{ old('nama_wali') }}">
                                            @error('nama_wali')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Pekerjaan Ayah</label>
                                            <input type="text" name="pekerjaan_ayah"
                                                class="form-control form-control-soft"
                                                value="{{ old('pekerjaan_ayah') }}">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Pekerjaan Ibu</label>
                                            <input type="text" name="pekerjaan_ibu"
                                                class="form-control form-control-soft"
                                                value="{{ old('pekerjaan_ibu') }}">
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Pekerjaan Wali</label>
                                            <input type="text" name="pekerjaan_wali"
                                                class="form-control form-control-soft"
                                                value="{{ old('pekerjaan_wali') }}">
                                        </div>
                                    </div>
                                </div>

                                {{-- TOMBOL AKSI --}}
                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary">
                                        &larr; Kembali ke Beranda
                                    </a>

                                    <button type="submit" class="btn btn-primary btn-kirim">
                                        Kirim Pendaftaran
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .pendaftaran-hero {
            background: linear-gradient(180deg, #ffeef9 0%, #ffffff 45%, #f7f9ff 100%);
        }

        .pendaftar-title {
            color: #2f2450;
            font-weight: 700;
        }

        .pendaftar-subtitle {
            max-width: 540px;
            font-size: 0.95rem;
        }

        .pendaftar-pill {
            background: rgba(255, 111, 216, 0.16);
            color: #cc2c9b;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .pendaftar-card {
            border-radius: 18px;
        }

        .form-section+.form-section {
            border-top: 1px dashed #e5e7f5;
            padding-top: 1.5rem;
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #2f2450;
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

        .btn-kirim {
            background: linear-gradient(45deg, #ff6fd8, #3813c2);
            border: none;
            padding-inline: 1.8rem;
            border-radius: 999px;
            box-shadow: 0 10px 24px rgba(56, 19, 194, 0.25);
        }

        .btn-kirim:hover {
            filter: brightness(1.05);
        }

        @media (max-width: 767.98px) {
            .pendaftar-title {
                font-size: 1.5rem;
            }

            .pendaftaran-hero {
                padding-top: 3rem;
            }
        }

        .btn-tutorial {
            background: #ffeef9;
            color: #cc2c9b;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            border: none;
            padding: 4px 10px;
        }

        .btn-tutorial:hover {
            background: #ffd4f1;
        }
    </style>
@endpush

@push('scripts')
    {{-- Jenjang -> Kelas --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const jenjangSelect = document.getElementById('jenjang');
            const kelasSelect = document.getElementById('kelas');

            if (!jenjangSelect || !kelasSelect) return;

            const kelasOptions = {
                PreSchool: ['Calistung A', 'Calistung B'],
                SD: ['1 SD', '2 SD', '3 SD', '4 SD', '5 SD', '6 SD'],
                SMP: ['VII', 'VIII', 'IX'],
                SMA: ['X IPA', 'X IPS', 'XI IPA', 'XI IPS', 'XII IPA', 'XII IPS'],
            };

            function isiDropdownKelas(selectedKelas = null) {
                const jenjang = jenjangSelect.value;
                kelasSelect.innerHTML = '<option value="">-- Pilih Kelas --</option>';

                if (!kelasOptions[jenjang]) return;

                kelasOptions[jenjang].forEach(function(namaKelas) {
                    const opt = document.createElement('option');
                    opt.value = namaKelas;
                    opt.textContent = namaKelas;
                    if (selectedKelas && selectedKelas === namaKelas) {
                        opt.selected = true;
                    }
                    kelasSelect.appendChild(opt);
                });
            }

            jenjangSelect.addEventListener('change', function() {
                isiDropdownKelas();
            });

            const oldJenjang = @json(old('jenjang'));
            const oldKelas = @json(old('kelas'));

            if (oldJenjang) {
                jenjangSelect.value = oldJenjang;
                isiDropdownKelas(oldKelas);
            }
        });
    </script>

    {{-- Logika jumlah & nama siswa --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectKategori = document.getElementById('kategori_program');
            const multiSection = document.getElementById('multi-siswa-section');
            const jumlahInput = document.getElementById('jumlah_siswa');
            const listNamaContainer = document.getElementById('list-nama-siswa');
            const labelJumlah = document.getElementById('label_jumlah_siswa');
            const ketJumlah = document.getElementById('keterangan_jumlah');
            const oldDataEl = document.getElementById('old-data');

            if (!selectKategori || !multiSection || !jumlahInput || !listNamaContainer || !oldDataEl) return;

            const oldJumlah = parseInt(oldDataEl.dataset.oldJumlah || 0);
            let oldNama = [];
            try {
                oldNama = JSON.parse(oldDataEl.dataset.oldNama || '[]');
            } catch (e) {
                oldNama = [];
            }

            const configKategori = {
                'Private': {
                    min: 1,
                    max: 2,
                    label: 'Jumlah Siswa (Private)',
                    ket: 'Private: 1 sampai 2 siswa.'
                },
                'Semi Private': {
                    min: 1,
                    max: 3,
                    label: 'Jumlah Siswa (Semi Private)',
                    ket: 'Semi Private: maksimal 3 siswa per kelas.'
                },
                'Group': {
                    min: 3,
                    max: 5,
                    label: 'Jumlah Siswa (Group)',
                    ket: 'Group: maksimal 5 siswa per kelas.'
                }
            };

            function getConfigKategori() {
                const option = selectKategori.options[selectKategori.selectedIndex];
                if (!option) return null;
                const nama = option.dataset.nama;
                return configKategori[nama] || null;
            }

            function renderNamaFields(jumlah, oldNames = []) {
                listNamaContainer.innerHTML = '';

                if (!jumlah || jumlah < 2) return;

                for (let i = 2; i <= jumlah; i++) {
                    const idx = i - 2;

                    const div = document.createElement('div');
                    div.classList.add('mb-2');

                    const label = document.createElement('label');
                    label.classList.add('form-label');
                    label.textContent = 'Nama Siswa ' + i;

                    const input = document.createElement('input');
                    input.type = 'text';
                    input.name = 'nama_anggota[]';
                    input.classList.add('form-control', 'form-control-soft');
                    input.placeholder = 'Nama lengkap siswa ' + i;
                    if (oldNames[idx]) {
                        input.value = oldNames[idx];
                    }

                    div.appendChild(label);
                    div.appendChild(input);
                    listNamaContainer.appendChild(div);
                }
            }

            function applyKategori() {
                const cfg = getConfigKategori();

                if (!cfg) {
                    multiSection.classList.add('d-none');
                    jumlahInput.value = '';
                    listNamaContainer.innerHTML = '';
                    return;
                }

                multiSection.classList.remove('d-none');
                jumlahInput.min = cfg.min;
                jumlahInput.max = cfg.max;
                labelJumlah.textContent = cfg.label;
                ketJumlah.textContent = cfg.ket;
            }

            selectKategori.addEventListener('change', function() {
                applyKategori();
                jumlahInput.value = 1;
                renderNamaFields(1);
            });

            jumlahInput.addEventListener('input', function() {
                const cfg = getConfigKategori();
                if (!cfg) return;

                let jumlah = parseInt(this.value) || 0;
                if (jumlah < cfg.min) jumlah = cfg.min;
                if (jumlah > cfg.max) jumlah = cfg.max;
                this.value = jumlah;

                renderNamaFields(jumlah);
            });

            if (selectKategori.value) {
                applyKategori();

                if (oldJumlah) {
                    jumlahInput.value = oldJumlah;
                    renderNamaFields(oldJumlah, oldNama);
                } else {
                    jumlahInput.value = 1;
                    renderNamaFields(1);
                }
            }
        });
    </script>

    {{-- Batas jam per hari --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hariSelect = document.getElementById('hari_bimbel');
            const jamMulaiInput = document.getElementById('jam_mulai');

            function updateJamLimit() {
                const hari = hariSelect.value;

                jamMulaiInput.min = "10:00";

                if (hari === "sabtu") {
                    jamMulaiInput.max = "16:00";
                } else if (hari) {
                    jamMulaiInput.max = "17:00";
                } else {
                    jamMulaiInput.removeAttribute("max");
                }
            }

            hariSelect.addEventListener("change", updateJamLimit);

            if (hariSelect.value) {
                updateJamLimit();
            }
        });
    </script>

    <script>
        function showTutorial() {

            const steps = [{
                    title: 'Langkah 1',
                    html: `
<h4>Isi Data Siswa</h4>
<p>Masukkan nama lengkap, tanggal lahir, alamat, jenjang pendidikan, kelas, sekolah, dan nomor HP yang aktif.</p>
`
                },
                {
                    title: 'Langkah 2',
                    html: `
<h4>Pilih Mata Pelajaran</h4>
<p>Centang mata pelajaran yang ingin diikuti dalam program bimbingan belajar.</p>
`
                },
                {
                    title: 'Langkah 3',
                    html: `
<h4>Pilih Kategori Program</h4>
<p>Pilih jenis program bimbel yang tersedia sesuai kebutuhan belajar.</p>
`
                },
                {
                    title: 'Langkah 4',
                    html: `
<h4>Tentukan Jadwal</h4>
<p>Pilih hari bimbel dan jam mulai sesuai waktu luang siswa.</p>
`
                },
                {
                    title: 'Langkah 5',
                    html: `
<h4>Isi Data Orang Tua</h4>
<p>Data orang tua bersifat opsional tetapi sangat membantu admin dalam proses konfirmasi.</p>
`
                },
                {
                    title: 'Langkah 6',
                    html: `
<h4>Kirim Pendaftaran</h4>
<p>Klik tombol <b>Kirim Pendaftaran</b>. Data akan langsung masuk ke sistem admin.</p>
`
                }
            ]

            let currentStep = 0

            function showStep() {

                Swal.fire({
                    title: steps[currentStep].title,
                    html: steps[currentStep].html,
                    icon: 'info',
                    showCancelButton: currentStep > 0,
                    confirmButtonText: currentStep === steps.length - 1 ? 'Selesai' : 'Lanjut',
                    cancelButtonText: 'Kembali',
                    confirmButtonColor: '#ff6fd8',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {

                    if (result.isConfirmed) {

                        currentStep++

                        if (currentStep < steps.length) {
                            showStep()
                        }

                    }

                    if (result.dismiss === Swal.DismissReason.cancel) {

                        currentStep--

                        if (currentStep >= 0) {
                            showStep()
                        }

                    }

                })

            }

            showStep()

        }
    </script>
@endpush
