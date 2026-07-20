<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        .sidebar-heading {
            font-size: 1rem !important;
            /* default 0.50rem, silakan perbesar */
            font-weight: 700 !important;
            letter-spacing: 1px;
        }

        /* BRAND SIDEBAR */
        .sidebar-brand {
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            padding: 20px 10px;
            line-height: 1.4;
            white-space: normal;
        }

        /* JUDUL SECTION (KELAS, DATA, KONFIRMASI, dll) */
        .sidebar-heading {
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.6);
            padding: 12px 16px 6px;
        }

        /* MENU ITEM */
        .sidebar .nav-item .nav-link {
            padding: 10px 16px;
            display: flex;
            align-items: center;
            font-size: 0.85rem;
        }

        /* ICON */
        .sidebar .nav-item .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
            font-size: 14px;
        }

        /* GARIS PEMISAH */
        .sidebar-divider {
            margin: 10px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* SUBMENU */
        .collapse-inner .collapse-item {
            font-size: 0.8rem;
            padding: 8px 20px;
        }

        /* FIX BRAND SIDEBAR TERPOTONG */
        .sidebar-brand {
            height: auto !important;
            min-height: 80px;
            padding: 20px 10px !important;
            display: flex !important;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            line-height: 1.4;
            white-space: normal;
        }

        .sidebar-brand-text {
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            letter-spacing: 1px;
        }

        body {
            overflow: hidden;
        }

        .sidebar {
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            /* sidebar bisa scroll */
        }

        #content-wrapper {
            margin-left: 14rem;
            /* default SB Admin */
            height: 100vh;
            overflow-y: auto;
            /* konten scroll terpisah */
        }

        .sidebar::-webkit-scrollbar,
        .content-wrapper::-webkit-scrollbar {
            width: 6px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border: 2px solid #6f63ff;
        }

        .user-dropdown {
            min-width: 220px;
            border-radius: 12px;
            padding: 0.75rem 0;
        }

        .user-dropdown .dropdown-header {
            padding: 1rem;
        }

        .user-dropdown .dropdown-item {
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .user-dropdown .dropdown-item:hover {
            background-color: #f8f9fc;
        }

        /* ===== Sidebar Close Button + Overlay (tambahan, tidak ubah yang lain) ===== */
        .sidebar-close {
            position: fixed !important;
            top: 12px !important;
            right: 12px !important;
            z-index: 99999 !important;
            width: 42px !important;
            height: 42px !important;
            border-radius: 12px !important;
            border: 0 !important;
            background: rgba(0, 0, 0, .35) !important;
            color: #fff !important;
            font-size: 20px !important;
            cursor: pointer !important;
            display: none;
            /* default sembunyi */
        }

        @media (min-width: 768px) {
            .sidebar-close {
                display: none !important;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="{{ asset('bimbel.png') }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>@yield('title', 'Dashboard Admin')</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('admin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/custom.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @stack('styles')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center"
                href="{{ route('admin.dashboard') }}">
                <span class="font-weight-bold">BIMBEL BELAJAR YUK</span>
            </a>


            <button id="btnCloseSidebar" class="sidebar-close" type="button" aria-label="Tutup menu">
                ✕
            </button>

            <hr class="sidebar-divider my-0">


            <!-- Menu Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Beranda</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Kelas
            </div>

            {{-- MENU KATEGORI KELAS --}}
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseKategori"
                    aria-expanded="true" aria-controls="collapseKategori">
                    <i class="fas fa-window-restore"></i>
                    <span>Kategori Kelas</span>
                </a>
                <div id="collapseKategori" class="collapse" aria-labelledby="headingKategori"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">MENU KATEGORI KELAS:</h6>
                        <a class="collapse-item" href="{{ route('admin.kategori.index') }}">Lihat kategori kelas</a>
                        <a class="collapse-item" href="{{ route('admin.kategori.create') }}">Tambah kategori kelas</a>
                    </div>
                </div>
            </li>

            {{-- MENU KELAS --}}
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseKelas"
                    aria-expanded="true" aria-controls="collapseKelas">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Kelas</span>
                </a>
                <div id="collapseKelas" class="collapse" aria-labelledby="headingKelas" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">MENU KELAS:</h6>
                        <a class="collapse-item" href="{{ route('admin.kelas.index') }}">Lihat kelas</a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Data
            </div>

            {{-- DATA SISWA --}}
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSiswa"
                    aria-expanded="true" aria-controls="collapseSiswa">
                    <i class="fas fa-address-card"></i>
                    <span>Data Siswa</span>
                </a>
                <div id="collapseSiswa" class="collapse" aria-labelledby="headingSiswa" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">MENU DATA SISWA:</h6>
                        <a class="collapse-item" href="{{ route('admin.data-siswa.index') }}">Lihat data
                            siswa</a>
                    </div>
                </div>
            </li>

            {{-- MENU PEMBAYARAN --}}
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePembayaran"
                    aria-expanded="true" aria-controls="collapsePembayaran">
                    <i class="fas fa-wallet"></i>
                    <span>Data Pembayaran</span>
                </a>
                <div id="collapsePembayaran" class="collapse" aria-labelledby="headingPembayaran"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">MENU DATA PEMBAYARAN:</h6>
                        <a class="collapse-item" href="{{ route('admin.data-pembayaran.index') }}">Lihat data
                            pembayaran</a>
                    </div>
                </div>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Konfirmasi
            </div>

            {{-- MENU KONFIRMASI PENDAFTARAN --}}
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseKonfirmasiPembayaran" aria-expanded="true"
                    aria-controls="collapseKonfirmasiPembayaran">
                    <i class="fas fa-address-card"></i>
                    <span>Konfirmasi Pendaftaran</span>
                </a>
                <div id="collapseKonfirmasiPembayaran" class="collapse" aria-labelledby="headingKonfirmasiPembayaran"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">MENU KONFIRMASI:</h6>
                        <a class="collapse-item" href="{{ route('admin.konfirmasi-pendaftaran.index') }}">Lihat data
                            konfirmasi</a>
                    </div>
                </div>
            </li>


            {{-- MENU KONFIRMASI PEMBAYARAN --}}
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseKonfirmasiPendaftaran" aria-expanded="true"
                    aria-controls="collapseKonfirmasiPendaftaran">
                    <i class="fas fa-address-card"></i>
                    <span>Konfirmasi Pembayaran</span>
                </a>
                <div id="collapseKonfirmasiPendaftaran" class="collapse"
                    aria-labelledby="headingKonfirmasiPendafataran" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">MENU KONFIRMASI:</h6>
                        <a class="collapse-item" href="{{ route('admin.pembayaran.index') }}">Lihat data konfirmasi
                        </a>
                    </div>
                </div>
            </li>



            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                Laporan
            </div>

            {{-- MENU LAPORAN DATA SISWA & PEMBAYARAN BIMBEL --}}
            <li class="nav-item">
                <a class="nav-link collapsed" href="" data-toggle="collapse"
                    data-target="#collapseLaporanSiswa" aria-expanded="true" aria-controls="collapseLaporanSiswa">
                    <i class="fas fa-folder-open"></i>
                    <span>Siswa & Pembayaran</span>
                </a>
                <div id="collapseLaporanSiswa" class="collapse" aria-labelledby="headingLaporanSiswa"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">MENU LAPORAN:</h6>
                        <a class="collapse-item" href="{{ route('admin.laporan-siswa.index') }}">Laporan Data
                            Siswa</a>
                        <a class="collapse-item" href="{{ route('admin.laporan-pembayaran.index') }}">Laporan
                            Pembayaran</a>
                    </div>
                </div>
            </li>

        </ul>
        <div id="sidebarOverlay" class="sidebar-overlay"></div>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form method="GET" action="{{ route('admin.search') }}"
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">

                        <div class="input-group">
                            <input type="text" name="q" class="form-control bg-light border-0 small"
                                placeholder="Cari siswa / kelas / pendaftaran..." value="{{ request('q') }}"
                                aria-label="Search">

                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>


                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                @if (($notifTotal ?? 0) > 0)
                                    <span class="badge badge-danger badge-counter">{{ $notifTotal }}</span>
                                @endif
                            </a>

                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Notifikasi
                                </h6>

                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ url('/admin/konfirmasi-pendaftaran') }}">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-user-clock text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">Pendaftaran</div>
                                        <span>{{ $notifPendaftaran ?? 0 }} pendaftaran menunggu konfirmasi</span>
                                    </div>
                                </a>

                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ url('/admin/pembayaran') }}">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-money-check-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">Pembayaran</div>
                                        <span>{{ $notifPembayaran ?? 0 }} pembayaran pending</span>
                                    </div>
                                </a>

                                @if (($notifTotal ?? 0) === 0)
                                    <div class="dropdown-item text-center small text-gray-500">
                                        Tidak ada notifikasi baru.
                                    </div>
                                @endif
                            </div>
                        </li>





                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                                id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">

                                <div class="text-right mr-2 d-none d-lg-block">
                                    <div class="font-weight-bold text-gray-800 small">
                                        {{ Auth::user()->name ?? 'Admin' }}
                                    </div>

                                </div>

                                <img class="img-profile rounded-circle user-avatar"
                                    src="{{ asset('admin/img/profile.jpg') }}" alt="Profile">
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow user-dropdown animated--grow-in"
                                aria-labelledby="userDropdown">

                                <div class="dropdown-header text-center">
                                    <img class="rounded-circle mb-2" src="{{ asset('admin/img/profile.jpg') }}"
                                        width="60" height="60" style="object-fit: cover;">
                                    <div class="font-weight-bold">
                                        {{ Auth::user()->name ?? 'Admin' }}
                                    </div>

                                </div>

                                <div class="dropdown-divider"></div>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    class="d-none">
                                    @csrf
                                </form>

                                <a class="dropdown-item text-danger text-center" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </a>
                            </div>
                        </li>



                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid mb-5">
                    {{-- FLASH MESSAGE / ALERT GLOBAL --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    {{-- END FLASH MESSAGE --}}
                    @yield('content')

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Bimbel Belajar Yuk Jambi {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>

        </div>
        <!-- End of Content Wrapper -->



    </div>
    <!-- End of Page Wrapper -->

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>



    <script src="{{ asset('admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
    <script>
        (function() {
            const btnClose = document.getElementById('btnCloseSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const body = document.body;
            const sidebar = document.getElementById('accordionSidebar');
            const btnOpen = document.getElementById('sidebarToggleTop');

            function isMobile() {
                return window.innerWidth < 768;
            }

            function openUI() {
                if (!overlay || !btnClose) return;
                overlay.classList.add('show');
                btnClose.style.display = 'block';
            }

            function closeUI() {
                if (!overlay || !btnClose) return;
                overlay.classList.remove('show');
                btnClose.style.display = 'none';
            }

            function closeSidebar() {
                // tutup sidebar SB Admin
                body.classList.remove('sidebar-toggled');
                if (sidebar) sidebar.classList.remove('toggled');

                // tutup overlay + tombol
                closeUI();
            }

            // default: tombol hidden
            if (btnClose) btnClose.style.display = 'none';

            // klik hamburger: tampilkan overlay + tombol (mobile)
            if (btnOpen) {
                btnOpen.addEventListener('click', function() {
                    if (isMobile()) {
                        // sb-admin-2 akan toggle classnya sendiri, kita cuma tampilkan UI
                        openUI();
                    } else {
                        closeUI();
                    }
                });
            }

            // klik X
            if (btnClose) btnClose.addEventListener('click', closeSidebar);

            // klik overlay
            if (overlay) overlay.addEventListener('click', closeSidebar);

            // kalau sidebar ditutup lewat mekanisme lain, jaga UI tetap sync
            document.addEventListener('click', function() {
                // kalau sudah tidak sidebar-toggled, pastikan overlay & X hilang
                if (!body.classList.contains('sidebar-toggled')) {
                    closeUI();
                }
            });

            // resize: kalau sudah desktop, matikan overlay + tombol
            window.addEventListener('resize', function() {
                if (!isMobile()) closeUI();
            });
        })();
    </script>


    @stack('scripts')


</body>

</html>
