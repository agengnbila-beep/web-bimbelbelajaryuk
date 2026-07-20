<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/png" href="{{ asset('bimbel.png') }}">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="{{ asset('kider/lib/img/favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@600&family=Lobster+Two:wght@700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('kider/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('kider/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('kider/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('kider/css/style.css') }}" rel="stylesheet">

    <title>@yield('title', 'Belajar Yuk Jambi')</title>
    @stack('styles')
</head>

<body id="page-top">
    <div class="w-100 bg-white p-0">

        {{-- Spinner --}}
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top px-0 py-lg-0">
            <a href="{{ route('siswa.dashboard') }}" class="navbar-brand">
                <h1 class="m-0 text-primary" style="padding-left: 10px;">
                    Belajar Yuk Jambi
                </h1>
            </a>

            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="{{ route('siswa.dashboard') }}"
                        class="nav-item nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                        Beranda
                    </a>
                    <a class="nav-link" href="{{ route('siswa.kategori.index') }}">
                        Kategori Kelas
                    </a>

                    <div class="navbar-nav ms-auto d-flex align-items-center">

                        {{-- DROPDOWN DAFTAR --}}
                        <div class="nav-item dropdown me-3">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Daftar</a>
                            <div class="dropdown-menu rounded-0 rounded-bottom border-0 shadow-sm m-0">
                                <a href="{{ route('siswa.pendaftaran.create') }}" class="dropdown-item">
                                    Form Pendaftaran
                                </a>
                                <a href="{{ route('siswa.pembayaran.create') }}" class="dropdown-item">
                                    Form Pembayaran
                                </a>
                                <a class="dropdown-item" href="{{ route('siswa.status') }}">
                                    Status Pendaftaran & Pembayaran
                                </a>
                            </div>
                        </div>

                        {{-- ICON IG & WA (POSISI DI TENGAH) --}}
                        <div class="d-flex align-items-center mx-3 social-icon">
                            <a href="https://instagram.com/belajaryukjambi" target="_blank" class="me-3">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://wa.me/6281377895415" target="_blank" class="me-3">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            <a href="https://m.facebook.com/belajaryukjmb" target="_blank">
                                <i class="bi bi-facebook"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Profil + Logout --}}
                <div class="d-flex align-items-center">
                    @auth
                        @php
                            $user = auth()->user();
                            $initial = strtoupper(mb_substr($user->name, 0, 1));
                            $photoUrl = $user->photo ? asset('storage/' . $user->photo) : null;
                        @endphp

                        <div class="dropdown me-3">
                            <button class="btn border-0 p-0" type="button" id="profileDropdown" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow"
                                    style="width: 50px; height: 50px; overflow:hidden;">

                                    @if ($photoUrl)
                                        <img src="{{ $photoUrl }}" alt="Foto Profil"
                                            style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <span class="fw-bold" style="font-size: 20px;">{{ $initial }}</span>
                                    @endif

                                </div>
                            </button>


                            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-3"
                                aria-labelledby="profileDropdown" style="min-width: 230px;">

                                <div class="d-flex align-items-center mb-3">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                        style="width: 55px; height: 55px; overflow:hidden;">

                                        @if ($photoUrl)
                                            <img src="{{ $photoUrl }}" alt="Foto Profil"
                                                style="width:100%;height:100%;object-fit:cover;">
                                        @else
                                            <span class="fw-bold" style="font-size: 22px;">{{ $initial }}</span>
                                        @endif

                                    </div>

                                    <div>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <div class="small text-muted">{{ $user->email }}</div>
                                    </div>
                                </div>
                                <hr class="my-2">

                                <a class="dropdown-item d-flex align-items-center gap-2 py-2"
                                    href="{{ route('siswa.profile.edit') }}">
                                    <i class="fa fa-user-edit text-primary"></i>
                                    <span>Edit Profil</span>
                                </a>

                                <div class="px-2 mt-2">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2">
                                            <i class="fa fa-sign-out-alt"></i>
                                            <span>Logout</span>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        {{-- ==== TEMPAT ISI HALAMAN ==== --}}
        @yield('content')

        <!-- Footer Start -->
        <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">

                    <!-- Kontak -->
                    <div class="col-lg-3 col-md-6">
                        <h3 class="text-white mb-4">Hubungi Kami</h3>
                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>JI. Yulius Usman RT.13 Ruko No. 1
                            Pematang Sulur, Jambi (Maps: Belajar Yuk Course)</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+62 813-7789-5415</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>belajaryukjambi@gmail.com</p>

                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href="https://instagram.com/belajaryukjambi">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a class="btn btn-outline-light btn-social" href="https://m.facebook.com/belajaryukjmb">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="btn btn-outline-light btn-social" href="https://wa.me/6281377895415">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    <!-- BROSUR -->
                    <div class="col-lg-6 col-md-6">
                        <h3 class="text-white mb-4">Brosur</h3>
                        <div class="row g-2">

                            <!-- Brosur 1 -->
                            <div class="col-4">
                                <a href="#" class="d-block" data-bs-toggle="modal"
                                    data-bs-target="#brosurModal" data-img="{{ asset('kider/img/brosur1.jpg') }}">
                                    <img src="{{ asset('kider/img/brosur1.jpg') }}" class="img-fluid rounded"
                                        alt="Brosur 1">
                                </a>
                            </div>

                            <!-- Brosur 2 -->
                            <div class="col-4">
                                <a href="#" class="d-block" data-bs-toggle="modal"
                                    data-bs-target="#brosurModal" data-img="{{ asset('kider/img/brosur2.jpg') }}">
                                    <img src="{{ asset('kider/img/brosur2.jpg') }}" class="img-fluid rounded"
                                        alt="Brosur 2">
                                </a>
                            </div>

                            <!-- Brosur 3 -->
                            <div class="col-4">
                                <a href="#" class="d-block" data-bs-toggle="modal"
                                    data-bs-target="#brosurModal" data-img="{{ asset('kider/img/brosur4.jpg') }}">
                                    <img src="{{ asset('kider/img/brosur4.jpg') }}" class="img-fluid rounded"
                                        alt="Brosur 3">
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Footer End -->



        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    </div>

    <style>
        .social-icon i {
            font-size: 25px;
            color: #9b59b6;
            /* warna ungu lembut biar matching */
            transition: 0.2s ease-in-out;
        }

        .social-icon:hover i {
            color: #6c3483;
            transform: scale(1.2);
        }
    </style>

    <style>
        /* Membesarkan teks menu navbar */
        .navbar-nav .nav-link {
            font-size: 18px !important;
            /* ukuran teks */
            font-weight: 600 !important;
            /* tebalkan */
            padding: 10px 18px !important;
        }

        .navbar-nav .nav-link:hover {
            color: #6c3483 !important;
            /* warna hover */
            transform: scale(1.1);
            transition: 0.2s;
        }

        .dropdown-item {
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f3f4f6;
        }

        .dropdown-menu {
            border-radius: 12px;
            padding: 10px;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: #fff;
        }
    </style>



    {{-- JS --}}
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="{{ asset('kider/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('kider/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('kider/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('kider/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('kider/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('[data-bs-target="#brosurModal"]');
            const modalImage = document.getElementById('modalImage');

            links.forEach(link => {
                link.addEventListener('click', function() {
                    const imgSrc = this.getAttribute('data-img');
                    modalImage.setAttribute('src', imgSrc);
                });
            });
        });
    </script>



    <!-- Modal Preview Brosur -->
    <div class="modal fade" id="brosurModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 text-center">
                <button type="button" class="btn-close btn-close-white ms-auto me-2 mt-2" data-bs-dismiss="modal"
                    aria-label="Close"></button>
                <img id="modalImage" src="" class="img-fluid rounded" alt="Preview Brosur">
            </div>
        </div>
    </div>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Selamat Datang 👋',
                text: "{{ auth()->user()->name }} Berhasil Login ",
                timer: 2500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            })
        </script>
    @endif
</body>

</html>
