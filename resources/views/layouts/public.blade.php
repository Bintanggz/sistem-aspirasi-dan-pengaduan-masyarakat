<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SAPAMAS - Sistem Aspirasi dan Pengaduan Masyarakat')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #0c4a6e;
            --secondary: #0369a1;
            --accent: #0891b2;
            --light-bg: #f1f5f9;
            --border: #cbd5e1;
            --text: #334155;
            --text-light: #64748b;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: var(--text);
            line-height: 1.7;
            background: white;
        }
        .top-bar {
            background: var(--primary);
            color: white;
            font-size: 0.875rem;
            padding: 0.5rem 0;
        }
        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
        }
        .navbar-brand {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.35rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .nav-link {
            color: var(--text);
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: color 0.2s;
        }
        .nav-link:hover {
            color: var(--secondary);
        }
        .btn-login {
            color: var(--secondary);
            border: 1.5px solid var(--secondary);
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background: var(--secondary);
            color: white;
        }
        footer {
            background: #1e293b;
            color: #94a3b8;
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }
        footer h6 {
            color: white;
            font-weight: 600;
            margin-bottom: 1.25rem;
            font-size: 1rem;
        }
        footer ul {
            list-style: none;
            padding: 0;
        }
        footer ul li {
            margin-bottom: 0.75rem;
        }
        footer a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.2s;
            font-size: 0.9rem;
        }
        footer a:hover {
            color: white;
        }
        .footer-bottom {
            border-top: 1px solid #334155;
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            text-align: center;
            font-size: 0.875rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <i class="bi bi-telephone"></i> (021) 1234-5678 
                    <span class="ms-3"><i class="bi bi-envelope"></i> info@diskominfo.go.id</span>
                </div>
                <div class="col-md-6 text-md-end">
                    <i class="bi bi-clock"></i> Senin - Jumat: 08.00 - 16.00 WIB
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-building"></i>
                <span>SAPAMAS</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('tentang') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('panduan') }}">Panduan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kontak') }}">Kontak</a></li>
                    <li class="nav-item ms-2">
                        @auth
                            @if(auth()->user()->isMasyarakat())
                                <a class="nav-link btn-login" href="{{ route('masyarakat.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            @elseif(auth()->user()->isAdmin())
                                <a class="nav-link btn-login" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            @elseif(auth()->user()->isPetugas())
                                <a class="nav-link btn-login" href="{{ route('petugas.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            @elseif(auth()->user()->isKepala())
                                <a class="nav-link btn-login" href="{{ route('kepala.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            @endif
                        @else
                            <a class="nav-link btn-login" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Masuk
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h6>SAPAMAS</h6>
                    <p>Sistem Aspirasi dan Pengaduan Masyarakat Dinas Komunikasi dan Informatika.</p>
                    <p>Melayani dengan sepenuh hati untuk masyarakat yang lebih baik.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h6>Navigasi</h6>
                    <ul>
                        <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('panduan') }}">Panduan Penggunaan</a></li>
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="{{ route('kontak') }}">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6>Layanan</h6>
                    <ul>
                        @auth
                            @if(auth()->user()->isMasyarakat())
                                <li><a href="{{ route('masyarakat.reports.create') }}">Buat Pengaduan</a></li>
                                <li><a href="{{ route('masyarakat.dashboard') }}">Lacak Status</a></li>
                            @else
                                <li><a href="{{ route('masyarakat.reports.create') }}">Buat Pengaduan</a></li>
                                <li><a href="{{ route('masyarakat.dashboard') }}">Lacak Status</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('register') }}">Buat Pengaduan</a></li>
                            <li><a href="{{ route('login') }}">Lacak Status</a></li>
                        @endauth
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="{{ route('kontak') }}">Bantuan</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6>Kontak</h6>
                    <ul>
                        <li><i class="bi bi-geo-alt"></i> Jl. Pemuda No. 123, Kota</li>
                        <li><i class="bi bi-telephone"></i> (021) 1234-5678</li>
                        <li><i class="bi bi-envelope"></i> info@diskominfo.go.id</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 SAPAMAS - Dinas Komunikasi dan Informatika. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

