<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EduLens - WebGIS Pendidikan Kendal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Space+Grotesk:wght@500;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
        }

        /* NAVBAR */
        .navbar-dark-custom {
            background: #111827 !important;
            border-bottom: 1px solid #334155;
            padding: 18px 0;
        }

        .brand-wrapper {
            display: flex;
            align-items: center;
            gap: 16px;
            text-decoration: none;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: linear-gradient(135deg,#38bdf8,#34d399);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 0 20px rgba(56,189,248,.3);
        }

        .brand-logo svg {
            width: 32px;
            height: 32px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .brand-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: -1px;
            color: white;
            margin-bottom: 4px;
        }

        .brand-subtitle {
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #38bdf8 !important;
        }

        .card-dark {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            transition: 0.2s;
        }

        .card-dark:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.5);
        }

        .btn-custom-glow {
            background: linear-gradient(135deg,#38bdf8,#34d399);
            color: white;
            border: none;
            font-weight: 700;
            box-shadow: 0 0 20px rgba(56,189,248,0.4);
        }

        .btn-custom-glow:hover {
            color: white;
            transform: translateY(-2px);
        }

        footer {
            background: #111827;
            border-top: 1px solid #334155;
        }

        @media (max-width: 768px) {
            .brand-name {
                font-size: 1.6rem;
            }

            .brand-logo {
                width: 50px;
                height: 50px;
            }

            .brand-logo svg {
                width: 26px;
                height: 26px;
            }
        }
    </style>

    @yield('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-dark-custom">
    <div class="container">

        <a class="brand-wrapper" href="{{ route('landing') }}">

            <div class="brand-logo">
                <svg fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     viewBox="0 0 24 24">

                    <!-- pin lokasi -->
                    <path d="M12 21s-6-4.5-6-10a6 6 0 1112 0c0 5.5-6 10-6 10z"/>

                    <!-- lensa -->
                    <circle cx="12" cy="11" r="2.5"/>
                </svg>
            </div>

            <div class="brand-text">
                <span class="brand-name">
                    EduLens
                </span>

                <span class="brand-subtitle">
                    WEBGIS PENDIDIKAN KABUPATEN KENDAL
                </span>
            </div>

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link px-3"
                       href="{{ route('landing') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3"
                       href="{{ route('map.index') }}">
                        Peta Sebaran
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3"
                       href="{{ route('charts.index') }}">
                        Analisis Grafik
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3"
                       href="{{ route('report.create') }}">
                        Lapor Fasilitas
                    </a>
                </li>

                @auth
                    <li class="nav-item me-2">
                        <a class="btn btn-outline-light btn-sm"
                           href="{{ route('admin.dashboard') }}">
                            Dashboard Admin
                        </a>
                    </li>

                    <li class="nav-item">
    <form method="POST"
          action="{{ route('logout') }}"
          class="d-flex align-items-center">
        @csrf

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin keluar?')">
            Logout
        </button>
    </form>
</li>
                @else
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-custom-glow px-3"
                           href="{{ route('login') }}">
                            Login Instansi
                        </a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    @yield('content')
</div>

<footer class="text-center text-white-50 py-4 mt-5">
    <p class="mb-0 small">
        © {{ date('Y') }} EduLens · WebGIS Ketimpangan Pendidikan Kabupaten Kendal
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')

</body>
</html>
