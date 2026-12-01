
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SMP Alam NWDI')</title>

    <!-- Bootstrap Lokal -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Utama -->
    <style>
        :root {
            --hijau: #176b4d;
            --hijau-tua: #0f5132;
            --hijau-muda: #eaf4ee;
            --krem: #f7f5e9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: #ffffff;
            color: #17352a;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* NAVBAR */
        .navbar {
            background-color: #ffffff;
        }

        .navbar-brand {
            font-size: 15px;
            line-height: 1.3;
            font-weight: bold;
            color: var(--hijau) !important;
        }

        .navbar-brand img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .nav-link {
            color: #315548 !important;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-link:hover {
            color: var(--hijau) !important;
        }

        .btn-hijau {
            background-color: var(--hijau);
            color: white;
            border: none;
        }

        .btn-hijau:hover {
            background-color: var(--hijau-tua);
            color: white;
        }

        @media (min-width: 992px) {
            .navbar .navbar-nav {
                margin-right: 55px;
            }
        }

        /* FOOTER */
        footer {
            background-color: var(--hijau-tua);
            color: white;
            margin-top: 20px;
        }

        .footer-kontak {
            background-color: #0f5132;
            color: white;
            padding: 25px 0 15px;
            margin-top: 20px;
        }

        .footer-title {
            text-align: center;
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 22px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 35px;
        }

        .footer-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            transition: transform 0.2s;
        }

        .footer-item:hover {
            color: white;
            transform: translateY(-3px);
        }

        .footer-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer-icon svg {
            width: 29px;
            height: 29px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .footer-icon.alamat {
            color: #ffb74d;
        }

        .footer-icon.email {
            color: #ea4335;
        }

        .footer-icon.whatsapp {
            color: #25d366;
        }

        .footer-icon.instagram {
            color: #e4405f;
        }

        .footer-icon.tiktok {
            color: #25f4ee;
        }

        /* FOOTER BOTTOM */
        .footer-bottom {
            text-align: center;
            border-top: 1px solid rgba(255,255,255,.18);
            margin-top: 28px;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: rgba(255,255,255,.8);
            font-size: 11px;
        }

        .admin-login-link {
            color: #d4e5da;
            text-decoration: none;
            font-size: 11px;
            transition: .2s;
        }

        .admin-login-link:hover {
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 576px) {
            .footer-links {
                gap: 22px;
            }

            .footer-icon {
                width: 34px;
                height: 34px;
            }

            .footer-icon svg {
                width: 26px;
                height: 26px;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>

    @stack('styles')

</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg shadow-sm sticky-top">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center"
               href="{{ url('/') }}">

                <img src="{{ asset('images/logo_sekolah.jpeg') }}"
                     alt="Logo SMP Alam NWDI"
                     class="me-2">

                <div>
                    <div>SMP ALAM NWDI</div>
                    <small class="text-muted">
                        Berakar di Iman, Melangkah ke Dunia
                    </small>
                </div>

            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/profil') }}">
                            Profil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#program') }}">
                            Program
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#kegiatan') }}">
                            Kegiatan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#berita') }}">
                            Berita
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#galeri') }}">
                            Galeri
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#ppdb') }}">
                            PPDB
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#kontak') }}">
                            Kontak
                        </a>
                    </li>

                </ul>

            </div>

        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer id="kontak" class="footer-kontak">

        <div class="container">

            <h5 class="footer-title">Hubungi kami</h5>

            <div class="footer-links">

                <!-- ALAMAT -->
                <a href="#" class="footer-item">

                    <span class="footer-icon alamat">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 22s8-7.2 8-13a8 8 0 1 0-16 0c0 5.8 8 13 8 13"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>

                    </span>

                    <span>Alamat</span>

                </a>

                <!-- EMAIL -->
                <a href="#" class="footer-item">

                    <span class="footer-icon email">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>

                    </span>

                    <span>Email</span>

                </a>

                <!-- WHATSAPP -->
                <a href="https://wa.me/6287719113744"
                   class="footer-item"
                   target="_blank"
                   rel="noopener noreferrer">

                    <span class="footer-icon whatsapp">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.2-4.1A8.5 8.5 0 1 1 20 11.5Z"/>
                            <path d="M8.5 8.5c.5 2.8 2.2 4.5 5 5"/>
                        </svg>

                    </span>

                    <span>WhatsApp</span>

                </a>

                <!-- INSTAGRAM -->
                <a href="https://www.instagram.com/smp_alam?lqvp=bzI0MWo2eGc1Y2sw"
                   class="footer-item"
                   target="_blank"
                   rel="noopener noreferrer">

                    <span class="footer-icon instagram">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="1"/>
                        </svg>

                    </span>

                    <span>Instagram</span>

                </a>

                <!-- TIKTOK -->
                <a href="https://www.tiktok.com/@smp.alam?_r=1&amp;_t=ZS-9BYzPmxelfx"
                   class="footer-item"
                   target="_blank"
                   rel="noopener noreferrer">

                    <span class="footer-icon tiktok">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 3v12.2a4 4 0 1 1-4-4"/>
                            <path d="M14 3c.5 3 2.5 5 5 5.5"/>
                        </svg>

                    </span>

                    <span>TikTok</span>

                </a>

            </div>

            <!-- FOOTER BOTTOM -->
            <div class="footer-bottom">

                <small>
                    © {{ date('Y') }} 2026 Hak Cipta Dilindungi Oleh SMP Alam NWDI
                </small>

                <a href="{{ url('/admin/login') }}"
                   class="admin-login-link">

                    <i class="bi bi-lock"></i>
                    Login Admin

                </a>

            </div>

        </div>

    </footer>

    <!-- Bootstrap JavaScript Lokal -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    @stack('scripts')

</body>
</html>
