@extends('layouts.siswa')

@section('title', 'Belajar Yuk Jambi')

@section('content')
    {{-- PASTE semua bagian: Carousel, Facilities, About, Call to Action, Classes, Appointment, Team, Testimonial --}}
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src=" {{ asset('kider/img/carousel-1.jpg') }}" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                    style="background: rgba(0, 0, 0, .2);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-10 col-lg-8">
                                <h1 class="display-2 text-white animated slideInDown mb-4">Pilih program belajar yang sesuai
                                </h1>
                                <p class="fs-5 fw-medium text-white mb-4 pb-2">Program bimbel yang bisa diambil antara lain
                                    adalah Semi Private yaitu anak belajar dengan 1 guru 1 murid ditempat bimbel. Private
                                    yaitu anak belajar dirumah dan guru yang akan datang kerumah. Group Class yaitu anak
                                    bisa belajar bersama teman di bimbel dengan maksimal anak 5 orang. Jam belajar fleksibel
                                    dan bisa ganti hari jika anak-anak berhalangan hadir.</p>
                                <a href="{{ route('siswa.kategori.index') }}"
                                    class="btn btn-primary rounded-pill py-sm-3 px-sm-5 me-3 animated slideInLeft">Kelas</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('kider/img/carousel-2.jpg') }} " alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                    style="background: rgba(0, 0, 0, .2);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-10 col-lg-8">
                                <h1 class="display-2 text-white animated slideInDown mb-4">Bimbel Belajar Yuk</h1>
                                <p class="fs-5 fw-medium text-white mb-4 pb-2">Bimbingan belajar yang di peruntukan untuk
                                    siswa/i mulai dari Pre-School, SD, SMP dan juga SMA. Adapun matapelajaran yang dapat
                                    diambil antara lain adalah Math, English, Science dan juga Calistung. Pembayaran SPP
                                    sudah mencakup semua matapelajaran di Bimbel serta anak-anak juga bisa belajar pelajaran
                                    sekolah. Dalam 1 bulan anak mendapatkan 10x pertemuan dengan durasi belajar 1 Jam.</p>
                                <a href="{{ route('siswa.pendaftaran.create') }}"
                                    class="btn btn-primary rounded-pill py-sm-3 px-sm-5 me-3 animated slideInLeft">Belajar
                                    Yuk</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    {{-- Promo Free Trial Start --}}
    <div class="container-xxl py-4">
        <div class="container">
            @php
                $waNumber = '6281377895415';
                $waTextTrial = 'Halo Admin Belajar Yuk Jambi, saya ingin bertanya tentang promo Free Trial.';
                $waLinkTrial = 'https://wa.me/' . $waNumber . '?text=' . urlencode($waTextTrial);
            @endphp

            <div class="trial-banner">
                <div class="trial-banner-left">
                    <span class="trial-badge">🎁 Promo Info</span>
                    <h3 class="trial-title mb-2">Free Trial Belajar Yuk</h3>
                    <p class="trial-text mb-0">
                        Free trial tersedia hanya pada periode promo tertentu, maksimal
                        <strong>2 kali dalam seminggu</strong> dan mengikuti ketersediaan slot.
                    </p>
                </div>

                <div class="trial-banner-right">
                    <button type="button" class="btn btn-trial-info" onclick="showFreeTrialInfo()">
                        Lihat Detail
                    </button>
                    <a href="{{ $waLinkTrial }}" target="_blank" class="btn btn-trial-wa">
                        Tanya WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
    {{-- Promo Free Trial End --}}

    <!-- Facilities Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="mb-3">Kenapa Harus Belajar Yuk?</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="facility-item">
                        <div class="facility-icon bg-primary">
                            <span class="bg-primary"></span>
                            <i class="fa-solid fa-person-chalkboard fa-3x"></i>
                            <span class="bg-primary"></span>
                        </div>
                        <div class="facility-text bg-primary">
                            <h3 class="text-primary mb-3">Belajar Lebih Fokus</h3>
                            <p class="mb-0">Dengan sistem belajar 1 guru 1 anak belajar lebih kondusif dan anak bisa
                                bertanya lebih leluasa tentang materi yang belum dipahami.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="facility-item">
                        <div class="facility-icon bg-success">
                            <span class="bg-success"></span>
                            <i class="fa-solid fa-hand-holding-dollar fa-3x"></i>
                            <span class="bg-success"></span>
                        </div>
                        <div class="facility-text bg-success">
                            <h3 class="text-success mb-3">Biaya Terjangkau</h3>
                            <p class="mb-0">Dengan biaya yang sudah tertera anak sudah bisa belajar lebih dari 1
                                matapelajaran tanpa ada tambahan biaya
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="facility-item">
                        <div class="facility-icon bg-warning">
                            <span class="bg-warning"></span>
                            <i class="fa-regular fa-calendar-check fa-3x text-warning"></i>
                            <span class="bg-warning"></span>
                        </div>
                        <div class="facility-text bg-warning">
                            <h3 class="text-warning mb-3">Jadwal Fleksibel</h3>
                            <p class="mb-0">Anak bisa memilih jam dan hari sesuai dengan jadwal yang mereka bisa dan jika
                                tidak hadir bisa diganti hari lain.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="facility-item">
                        <div class="facility-icon bg-info">
                            <span class="bg-info"></span>
                            <i class="fa fa-chalkboard-teacher fa-3x text-info"></i>
                            <span class="bg-info"></span>
                        </div>
                        <div class="facility-text bg-info">
                            <h3 class="text-info mb-3">Materi Sesuai Pelajaran Sekolah</h3>
                            <p class="mb-0">Tidak hanya belajar tentang materi yang disediakan bimbel tapi anak juga bisa
                                fokus belajar materi sekolah dan membawa buku sekolah.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Facilities End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp program-box" data-wow-delay="0.1s">
                    <h1 class="section-title mb-4">Keunggulan Program Kami</h1>

                    <ul class="feature-list">
                        <li>Kursus didampingi oleh guru ahli</li>
                        <li>Kelompok belajar minimalis</li>
                        <li>Materi sesuai kurikulum pemerintah</li>
                        <li>Diajari sampai benar-benar bisa</li>
                        <li>Memiliki rumus simpel untuk mengerjakan tugas</li>
                    </ul>

                    <a class="btn-learn" href="{{ route('siswa.pendaftaran.create') }}">
                        Belajar Yuk
                    </a>
                </div>

                <div class="col-lg-6 about-img wow fadeInUp" data-wow-delay="0.5s">
                    <div class="row">
                        <div class="col-12 text-center">
                            <img class="img-fluid w-75 rounded-circle bg-light p-3"
                                src="{{ asset('kider/img/about-1.jpg') }}" alt="">
                        </div>
                        <div class="col-6 text-start" style="margin-top: -150px;">
                            <img class="img-fluid w-100 rounded-circle bg-light p-3"
                                src="{{ asset('kider/img/about-2.jpg') }}" alt="">
                        </div>
                        <div class="col-6 text-end" style="margin-top: -150px;">
                            <img class="img-fluid w-100 rounded-circle bg-light p-3"
                                src="{{ asset('kider/img/about-3.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Classes Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="mb-3">Mata Pelajaran Yang Tersedia</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="classes-item">
                        <div class="bg-light rounded-circle w-75 mx-auto p-3">
                            <img class="img-fluid rounded-circle" src="{{ asset('kider/img/classes-1.jpg') }} "
                                alt="">
                        </div>
                        <div class="bg-light rounded-4 p-4 pt-5 mt-n5 shadow-sm program-card">

                            <h3 class="program-title text-center mb-3">Calistung</h3>

                            <p class="program-desc text-center mb-4">
                                Belajar baca tulis hitung (CALISTUNG) dan pengetahuan umum sebelum masuk ke SD.
                            </p>

                            <div class="program-meta border-top border-3 border-warning pt-3 mt-2 text-start">
                                <span class="program-label text-warning fw-semibold d-block mb-1">Umur:</span>
                                <small class="text-muted">3–6 Tahun</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="classes-item">
                        <div class="bg-light rounded-circle w-75 mx-auto p-3">
                            <img class="img-fluid rounded-circle" src="{{ asset('kider/img/classes-2.jpg') }} "
                                alt="">
                        </div>
                        <div class="bg-light rounded-4 p-4 pt-5 mt-n5 shadow-sm program-card">

                            <h3 class="program-title text-center mb-3">Math</h3>

                            <p class="program-desc text-center mb-4">
                                Pembelajaran Materi Matematika Tahap Awal hingga
                                Lanjut (SD SMP SMA)
                            </p>

                            <div class="program-meta border-top border-3 border-warning pt-3 mt-2 text-start">
                                <span class="program-label text-warning fw-semibold d-block mb-1">Umur:</span>
                                <small class="text-muted">6-18 Tahun </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="classes-item">
                        <div class="bg-light rounded-circle w-75 mx-auto p-3">
                            <img class="img-fluid rounded-circle" src="{{ asset('kider/img/classes-3.jpg') }} "
                                alt="">
                        </div>
                        <div class="bg-light rounded-4 p-4 pt-5 mt-n5 shadow-sm program-card">

                            <h3 class="program-title text-center mb-3">Science</h3>

                            <p class="program-desc text-center mb-4">
                                Pembelajaran Materi Science Tahap Awal hingga
                                Lanjut (SD SMP SMA)
                            </p>

                            <div class="program-meta border-top border-3 border-warning pt-3 mt-2 text-start">
                                <span class="program-label text-warning fw-semibold d-block mb-1">Umur:</span>
                                <small class="text-muted">6-18 Tahun </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="classes-item">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="classes-item">
                        <div class="bg-light rounded-circle w-75 mx-auto p-3">
                            <img class="img-fluid rounded-circle" src="{{ asset('kider/img/classes-5.jpg') }} "
                                alt="">
                        </div>
                        <div class="bg-light rounded-4 p-4 pt-5 mt-n5 shadow-sm program-card">

                            <h3 class="program-title text-center mb-3">English</h3>

                            <p class="program-desc text-center mb-4">
                                Pembelajaran Materi English Tahap Awal hingga
                                Lanjut (SD SMP SMA)
                            </p>

                            <div class="program-meta border-top border-3 border-warning pt-3 mt-2 text-start">
                                <span class="program-label text-warning fw-semibold d-block mb-1">Umur:</span>
                                <small class="text-muted">6-18 Tahun </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="classes-item">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Classes End -->


    <!-- Testimonial Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="mb-3">Testimonial</h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="testimonial-item bg-light rounded p-5">
                    <p class="fs-5">Terimakasih banyak ya Miss. Alhamdulillah Farah sudah bisa membaca semenjak belajar
                        di " Belajar Yuk". Miss" di Belajar Yuk juga Baik" dan sabar sekali mengajari Farah. Semoga
                        semakin sukses ya tempat Les BELAJAR YUK. Terimakasih banyak Miss.</p>
                    <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                        <img class="img-fluid flex-shrink-0 rounded-circle"
                            src="{{ asset('kider/img/testimonial-1.jpg') }}"
                            style="width:
                                90px; height: 90px;">
                        <div class="ps-3">
                            <h3 class="mb-1">Mama Farah</h3>
                            <span>Orang Tua</span>
                        </div>
                        <i class="fa fa-quote-right fa-3x text-primary ms-auto d-none d-sm-flex"></i>
                    </div>
                </div>
                <div class="testimonial-item bg-light rounded p-5">
                    <p class="fs-5">Elza dan Eyra dapat peringkat I dan 4 Miss. Eyra sblm nya gak masuk 10 besar tapi
                        nilai ujiannya emang lebih tinggi semester ini.</p>
                    <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                        <img class="img-fluid flex-shrink-0 rounded-circle"
                            src="{{ asset('kider/img/testimonial-2.jpg') }}"
                            style="width:
                                90px; height: 90px;">
                        <div class="ps-3">
                            <h3 class="mb-1">Mama Elza dan Eyra</h3>
                            <span>Orang Tua</span>
                        </div>
                        <i class="fa fa-quote-right fa-3x text-primary ms-auto d-none d-sm-flex"></i>
                    </div>
                </div>
                <div class="testimonial-item bg-light rounded p-5">
                    <p class="fs-5">Aku sangat menikmati proses belajar di sini dan merasa percaya diri untuk menghadapi
                        ujian. Pengalaman belajar di sini benar-benar seru dan bermanfaat! Terima kasih, Belajar Yuk🙏🏻</p>
                    <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                        <img class="img-fluid flex-shrink-0 rounded-circle"
                            src="{{ asset('kider/img/testimonial-3.jpg') }}"
                            style="width:
                                90px; height: 90px;">
                        <div class="ps-3">
                            <h3 class="mb-1">Jihan Nabila Elthaf</h3>
                            <span>Siswa SMA kelas XI</span>
                        </div>
                        <i class="fa fa-quote-right fa-3x text-primary ms-auto d-none d-sm-flex"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <!-- Gallery Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h1 class="mb-2">Galeri Kegiatan Belajar</h1>
                <p class="text-muted mb-0">Dokumentasi suasana belajar di Belajar Yuk Jambi</p>
            </div>

            <div class="gallery-scroll wow fadeInUp" data-wow-delay="0.1s">

                <a href="{{ asset('kider/img/gallery/1.jpeg') }}" class="gallery-item">
                    <img src="{{ asset('kider/img/gallery/1.jpeg') }}" alt="Galeri 1">
                    <div class="gallery-overlay">
                        <div class="gallery-chip">
                            <i class="fa fa-camera me-2"></i> Dokumentasi
                        </div>
                    </div>
                </a>

                <a href="{{ asset('kider/img/gallery/2.jpeg') }}" class="gallery-item">
                    <img src="{{ asset('kider/img/gallery/2.jpeg') }}" alt="Galeri 2">
                    <div class="gallery-overlay">
                        <div class="gallery-chip">
                            <i class="fa fa-camera me-2"></i> Kelas
                        </div>
                    </div>
                </a>

                <a href="{{ asset('kider/img/gallery/3.jpeg') }}" class="gallery-item">
                    <img src="{{ asset('kider/img/gallery/3.jpeg') }}" alt="Galeri 3">
                    <div class="gallery-overlay">
                        <div class="gallery-chip">
                            <i class="fa fa-camera me-2"></i> Belajar
                        </div>
                    </div>
                </a>

                <a href="{{ asset('kider/img/gallery/4.jpeg') }}" class="gallery-item">
                    <img src="{{ asset('kider/img/gallery/4.jpeg') }}" alt="Galeri 4">
                    <div class="gallery-overlay">
                        <div class="gallery-chip">
                            <i class="fa fa-camera me-2"></i> Private
                        </div>
                    </div>
                </a>

                <a href="{{ asset('kider/img/gallery/5.jpeg') }}" class="gallery-item">
                    <img src="{{ asset('kider/img/gallery/5.jpeg') }}" alt="Galeri 5">
                    <div class="gallery-overlay">
                        <div class="gallery-chip">
                            <i class="fa fa-camera me-2"></i> Group
                        </div>
                    </div>
                </a>

                <a href="{{ asset('kider/img/gallery/6.jpeg') }}" class="gallery-item">
                    <img src="{{ asset('kider/img/gallery/6.jpeg') }}" alt="Galeri 6">
                    <div class="gallery-overlay">
                        <div class="gallery-chip">
                            <i class="fa fa-camera me-2"></i> Fun
                        </div>
                    </div>
                </a>

                <a href="{{ asset('kider/img/gallery/7.jpeg') }}" class="gallery-item">
                    <img src="{{ asset('kider/img/gallery/7.jpeg') }}" alt="Galeri 7">
                    <div class="gallery-overlay">
                        <div class="gallery-chip">
                            <i class="fa fa-camera me-2"></i> Progress
                        </div>
                    </div>
                </a>

            </div>

        </div>
    </div>
    <!-- Gallery End -->


    <style>
        .program-box {
            padding-left: 25px;
        }

        .section-title {
            font-size: 45px;
            font-weight: 700;
            color: #0f2936;
            letter-spacing: 0.5px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
        }

        .feature-list li {
            font-size: 25px;
            color: #546e7a;
            margin-bottom: 12px;
            padding-left: 28px;
            position: relative;
        }

        /* Icon centang */
        .feature-list li::before {
            content: "✔";
            position: absolute;
            left: 0;
            top: 2px;
            font-size: 16px;
            color: #a401ff;
            font-weight: 600;
        }

        /* Tombol Belajar Yuk */
        .btn-learn {
            display: inline-block;
            background: linear-gradient(90deg, #a401ff, #d37bff);
            color: #fff;
            font-size: 25px;
            padding: 12px 32px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(164, 1, 255, 0.3);
            transition: all 0.3s ease;
        }

        .btn-learn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(164, 1, 255, 0.45);
        }

        .program-card {
            background: #ffeef7;
            /* peach lembut */
            border-radius: 24px;
        }

        .program-title {
            font-size: 24px;
            font-weight: 700;
            color: #083042;
            /* sama nuansa title lain */
        }

        .program-desc {
            font-size: 14px;
            line-height: 1.6;
            color: #b612d8;
            /* ungu khas brand kamu */
        }

        .program-meta {
            font-size: 14px;
        }

        .program-label {
            letter-spacing: 0.3px;
        }

        /* ===== Gallery ===== */
        .gallery-item {
            position: relative;
            display: block;
            border-radius: 22px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 14px 34px rgba(16, 24, 40, .08);
            transform: translateZ(0);
        }

        .gallery-item img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                    rgba(0, 0, 0, .00) 40%,
                    rgba(0, 0, 0, .55) 100%);
            opacity: 0;
            transition: opacity .25s ease;
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
            padding: 16px;
        }

        .gallery-chip {
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .25);
            color: #fff;
            padding: 10px 12px;
            border-radius: 999px;
            font-weight: 650;
            backdrop-filter: blur(6px);
        }

        .gallery-item:hover img {
            transform: scale(1.06);
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        @media (max-width: 576px) {
            .gallery-item img {
                height: 210px;
            }
        }

        /* ===== Horizontal Gallery Scroll ===== */
        .gallery-scroll {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding-bottom: 10px;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
        }

        .gallery-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .gallery-scroll::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, .05);
            border-radius: 10px;
        }

        .gallery-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(90deg, #a401ff, #d37bff);
            border-radius: 10px;
        }

        /* Item */
        .gallery-item {
            flex: 0 0 320px;
            scroll-snap-align: start;
            border-radius: 22px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 14px 34px rgba(16, 24, 40, .08);
            background: #fff;
            transition: transform .25s ease;
        }

        .gallery-item img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.07);
        }

        /* Overlay */
        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                    rgba(0, 0, 0, 0) 40%,
                    rgba(0, 0, 0, .6) 100%);
            opacity: 0;
            transition: opacity .25s ease;
            display: flex;
            align-items: flex-end;
            padding: 16px;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-chip {
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .25);
            color: #fff;
            padding: 8px 14px;
            border-radius: 999px;
            font-weight: 600;
            backdrop-filter: blur(6px);
        }

        /* Mobile lebih kecil */
        @media (max-width: 576px) {
            .gallery-item {
                flex: 0 0 260px;
            }

            .gallery-item img {
                height: 200px;
            }
        }


        .trial-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 26px 28px;
            border-radius: 24px;
            background: linear-gradient(90deg, #fff1fa 0%, #f6f3ff 100%);
            box-shadow: 0 12px 30px rgba(164, 1, 255, 0.08);
            border: 1px solid rgba(164, 1, 255, 0.08);
        }

        .trial-banner-left {
            max-width: 720px;
        }

        .trial-badge {
            display: inline-block;
            background: rgba(164, 1, 255, 0.12);
            color: #a401ff;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .trial-title {
            font-size: 28px;
            font-weight: 700;
            color: #0f2936;
        }

        .trial-text {
            font-size: 16px;
            color: #5b5b7a;
            line-height: 1.7;
        }

        .trial-banner-right {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn-trial-info {
            background: #fff;
            color: #a401ff;
            border: 1px solid #d8b2ff;
            border-radius: 999px;
            padding: 12px 22px;
            font-weight: 600;
        }

        .btn-trial-info:hover {
            background: #f9f0ff;
            color: #8d00dd;
        }

        .btn-trial-wa {
            background: linear-gradient(90deg, #a401ff, #d37bff);
            color: #fff;
            border-radius: 999px;
            padding: 12px 22px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(164, 1, 255, 0.22);
        }

        .btn-trial-wa:hover {
            color: #fff;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .trial-banner {
                flex-direction: column;
                align-items: flex-start;
                padding: 22px 20px;
            }

            .trial-title {
                font-size: 23px;
            }

            .trial-banner-right {
                width: 100%;
                justify-content: flex-start;
            }
        }
    </style>
    @push('scripts')
        <script>
            function showFreeTrialInfo() {
                Swal.fire({
                    title: '🎁 Promo Free Trial',
                    html: `
                <div style="text-align:left; line-height:1.7;">
                    <p><b>Free Trial</b> tersedia hanya pada <b>periode promo tertentu</b>.</p>
                    <ul style="padding-left:18px; margin:10px 0;">
                        <li>Maksimal <b>2 kali dalam seminggu</b></li>
                        <li>Berlaku sesuai promo yang sedang aktif</li>
                        <li>Jadwal mengikuti ketersediaan slot</li>
                        <li>Konfirmasi dilakukan oleh admin</li>
                    </ul>
                    <p style="margin-top:10px;">
                        Untuk info promo yang sedang aktif, silakan hubungi admin melalui WhatsApp.
                    </p>
                </div>
            `,
                    icon: 'info',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#a401ff'
                });
            }
        </script>
    @endpush
@endsection
