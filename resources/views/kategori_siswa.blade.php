@extends('layouts.siswa')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    {{-- SECTION HERO KATEGORI --}}
    <section class="py-5 kategori-hero">
        <div class="container">

            @php
                $waNumber = '6281377895415';
                $waTextKategori = 'Halo Admin Bimbel Belajar Yuk, saya ingin bertanya tentang kategori kelas.';
                $waLinkKategori = 'https://wa.me/' . $waNumber . '?text=' . urlencode($waTextKategori);

                $waTextTrial =
                    'Halo Admin Belajar Yuk Jambi, saya ingin bertanya tentang promo Free Trial dan jadwal yang tersedia.';
                $waLinkTrial = 'https://wa.me/' . $waNumber . '?text=' . urlencode($waTextTrial);
            @endphp

            {{-- Heading --}}
            <div class="row align-items-center mb-4 mb-md-5">
                <div class="col-md-8">
                    <span class="badge rounded-pill px-3 py-2 mb-2 kategori-pill">
                        ✨ Pilih program belajar terbaikmu
                    </span>

                    <h1 class="fw-bold mb-2 kategori-title">
                        Kategori Kelas
                    </h1>

                    <p class="text-muted mb-0 kategori-subtitle">
                        Temukan tipe kelas yang paling nyaman buat kamu, mulai dari kelas semi private
                        sampai group bareng teman–teman.
                    </p>

                    {{-- INFO BOX --}}
                    <div class="kategori-info mt-3">
                        <div class="kategori-info-item">
                            <span class="kategori-info-icon">💳</span>
                            <div>
                                <div class="kategori-info-title">Biaya Pendaftaran</div>
                                <div class="kategori-info-text">
                                    Rp 200.000 <span class="text-muted">(sekali bayar)</span>
                                </div>
                            </div>
                        </div>

                        <div class="kategori-info-item">
                            <span class="kategori-info-icon">💬</span>
                            <div>
                                <div class="kategori-info-title">Kontak WhatsApp</div>
                                <div class="kategori-info-text">
                                    <a href="{{ $waLinkKategori }}" target="_blank" class="kategori-wa-link">
                                        Klik ini jika ingin bertanya
                                    </a>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="kategori-info-item kategori-info-btn" onclick="showFreeTrialInfo()">
                            <span class="kategori-info-icon">🎁</span>
                            <div class="text-start">
                                <div class="kategori-info-title">Info Free Trial</div>
                                <div class="kategori-info-text">
                                    Klik untuk lihat syarat promo
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-flex flex-column flex-md-row justify-content-md-end gap-2">


                        <a href="{{ route('siswa.pendaftaran.create') }}" class="btn btn-lg btn-kategori-cta">
                            + Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>

            {{-- LIST KATEGORI --}}
            <div class="row g-4">
                @forelse ($kategoris as $kategori)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm kategori-card">
                            <div class="card-body d-flex flex-column">

                                <span class="badge kategori-type-badge mb-2">
                                    {{ $kategori->nama_kategori ?? ($kategori->nama ?? 'Kategori') }}
                                </span>

                                @if (!empty($kategori->deskripsi))
                                    <ul class="list-unstyled small text-muted mb-3">
                                        @foreach (explode("\n", $kategori->deskripsi) as $baris)
                                            @if (trim($baris) !== '')
                                                <li class="d-flex mb-1">
                                                    <span class="me-2 kategori-bullet">●</span>
                                                    <span>{{ trim($baris) }}</span>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted small mb-3">
                                        Belum ada deskripsi untuk kategori ini.
                                    </p>
                                @endif

                                <div class="mt-auto">
                                    <p class="fw-bold mb-1 kategori-price">
                                        Rp {{ number_format($kategori->harga ?? 0, 0, ',', '.') }}
                                        <span class="text-muted fw-normal small"> / bulan</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">
                        Belum ada kategori yang tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .kategori-hero {
            background: linear-gradient(180deg, #fff0f7 0%, #ffffff 45%, #f5f7ff 100%);
        }

        .kategori-title {
            font-size: 1.9rem;
            color: #3b2e5a;
        }

        .kategori-subtitle {
            max-width: 520px;
        }

        .kategori-pill {
            background: rgba(255, 111, 216, 0.12);
            color: #cc2c9b;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-kategori-cta {
            background: linear-gradient(45deg, #ff6fd8, #3813c2);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding-inline: 1.8rem;
            box-shadow: 0 10px 25px rgba(56, 19, 194, 0.28);
        }

        .btn-kategori-cta:hover {
            filter: brightness(1.05);
            color: #fff;
            transform: translateY(-1px);
        }

        .kategori-card {
            border-radius: 18px;
            transition: all .18s ease-in-out;
        }

        .kategori-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(0, 0, 0, 0.09);
        }

        .kategori-type-badge {
            background: linear-gradient(45deg, #ff6fd8, #ffa96b);
            color: white;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 10px;
            padding: 6px 12px;
        }

        .kategori-bullet {
            color: #ff6fd8;
            font-size: 0.7rem;
            line-height: 1.6;
            margin-top: 3px;
        }

        .kategori-price {
            color: #2f2450;
            font-size: 1.05rem;
        }

        .btn-outline-kategori {
            border-radius: 999px;
            border: 1px solid #ff6fd8;
            color: #cc2c9b;
            background: #fff;
            font-weight: 600;
            padding-inline: 1.2rem;
        }

        .btn-outline-kategori:hover {
            background: linear-gradient(45deg, #ff6fd8, #3813c2);
            border-color: transparent;
            color: #fff;
        }

        .kategori-info {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 10px;
        }

        .kategori-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .82);
            border: 1px solid rgba(56, 19, 194, 0.08);
            box-shadow: 0 10px 24px rgba(0, 0, 0, .04);
        }

        .kategori-info-btn {
            border: 1px solid rgba(255, 111, 216, 0.18);
            cursor: pointer;
            transition: all .18s ease-in-out;
        }

        .kategori-info-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(56, 19, 194, 0.10);
            background: linear-gradient(180deg, #fff7fc 0%, #ffffff 100%);
        }

        .kategori-info-icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(255, 111, 216, .18), rgba(56, 19, 194, .12));
            font-size: 16px;
            flex-shrink: 0;
        }

        .kategori-info-title {
            font-weight: 800;
            font-size: .85rem;
            color: #3b2e5a;
            line-height: 1.1;
        }

        .kategori-info-text {
            font-size: .85rem;
            color: #2f2450;
        }

        .kategori-wa-link {
            color: #3813c2;
            font-weight: 700;
            text-decoration: none;
        }

        .kategori-wa-link:hover {
            text-decoration: underline;
        }

        .kategori-hero .text-muted {
            color: #3b2e5a !important;
        }

        .kategori-hero small,
        .kategori-hero .small {
            color: #5a4a82 !important;
        }

        .kategori-hero ul li span:last-child {
            color: #4a3c70;
        }

        @media (max-width: 767.98px) {
            .kategori-title {
                font-size: 1.6rem;
            }

            .btn-kategori-cta,
            .btn-outline-kategori {
                width: 100%;
            }

            .kategori-info-item {
                width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        function showFreeTrialInfo() {
            const waLinkTrial = @json($waLinkTrial);

            Swal.fire({
                title: '🎁 Info Free Trial',
                html: `
                    <div style="text-align:left; line-height:1.7; color:#3b2e5a;">
                        <p style="margin-bottom:10px;">
                            Belajar Yuk Jambi menyediakan <b>Free Trial</b> hanya pada <b>periode promo tertentu</b>.
                        </p>

                        <ul style="padding-left:18px; margin:0 0 12px 0;">
                            <li>Maksimal <b>2 kali dalam seminggu</b></li>
                            <li>Berlaku hanya saat promo sedang aktif</li>
                            <li>Jadwal trial mengikuti ketersediaan slot</li>
                            <li>Konfirmasi dilakukan terlebih dahulu oleh admin</li>
                        </ul>

                        <p style="margin:0;">
                            Untuk mengetahui promo yang sedang tersedia, silakan hubungi admin melalui WhatsApp.
                        </p>
                    </div>
                `,
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Hubungi WhatsApp',
                cancelButtonText: 'Tutup',
                confirmButtonColor: '#25D366',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(waLinkTrial, '_blank');
                }
            });
        }
    </script>
@endpush
