<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAPAMAS - Sistem Aspirasi dan Pengaduan Masyarakat</title>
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: var(--text);
            line-height: 1.7;
            background: white;
        }

        /* Navbar */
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

        .navbar-brand i {
            font-size: 1.5rem;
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

        /* Hero */
        .hero {
            background: linear-gradient(to bottom, #f8fafc 0%, white 100%);
            padding: 4rem 0 3rem;
        }

        .hero-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1.25rem;
            line-height: 1.2;
        }

        .hero-content p.lead {
            font-size: 1.15rem;
            color: var(--text-light);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .hero-badge {
            display: inline-block;
            background: #e0f2fe;
            color: var(--secondary);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary-custom:hover {
            background: var(--secondary);
            transform: translateY(-1px);
        }

        .btn-secondary-custom {
            background: white;
            color: var(--primary);
            padding: 0.75rem 2rem;
            border: 1.5px solid var(--border);
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-secondary-custom:hover {
            border-color: var(--secondary);
            color: var(--secondary);
        }

        .hero-image {
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .mockup-screen {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            height: 400px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        /* Info Bar */
        .info-bar {
            background: white;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 2rem 0;
        }

        .info-item {
            text-align: center;
        }

        .info-item i {
            font-size: 2rem;
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }

        .info-item h6 {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.25rem;
        }

        .info-item p {
            font-size: 0.875rem;
            color: var(--text-light);
            margin: 0;
        }

        /* Section */
        section {
            padding: 4rem 0;
        }

        .section-header {
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.75rem;
        }

        .section-header p {
            color: var(--text-light);
            font-size: 1.05rem;
        }

        /* Cards */
        .feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 2rem;
            height: 100%;
            transition: all 0.2s;
        }

        .feature-card:hover {
            border-color: var(--secondary);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            background: #e0f2fe;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
        }

        .feature-icon i {
            font-size: 1.75rem;
            color: var(--secondary);
        }

        .feature-card h5 {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.75rem;
            font-size: 1.1rem;
        }

        .feature-card p {
            color: var(--text-light);
            margin: 0;
            font-size: 0.95rem;
        }

        /* Flow */
        .flow-bg {
            background: var(--light-bg);
        }

        .flow-step {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.75rem;
            text-align: center;
            height: 100%;
            position: relative;
        }

        .step-number {
            width: 48px;
            height: 48px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            margin: 0 auto 1rem;
        }

        .flow-step h6 {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .flow-step p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Stats */
        .stats-section {
            background: var(--primary);
            color: white;
        }

        .stat-box {
            text-align: center;
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: block;
        }

        .stat-label {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        /* Categories */
        .category-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1.75rem;
            text-align: center;
            transition: all 0.2s;
            height: 100%;
        }

        .category-card:hover {
            border-color: var(--secondary);
            transform: translateY(-2px);
        }

        .category-icon {
            width: 64px;
            height: 64px;
            background: #e0f2fe;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .category-icon i {
            font-size: 1.75rem;
            color: var(--secondary);
        }

        .category-card h6 {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .category-card p {
            color: var(--text-light);
            font-size: 0.875rem;
            margin: 0;
        }

        /* Footer */
        footer {
            background: #1e293b;
            color: #94a3b8;
            padding: 3rem 0 1.5rem;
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

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2rem;
            }
            .section-header h2 {
                font-size: 1.75rem;
            }
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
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

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="hero-content">
                        <div class="hero-badge">
                            <i class="bi bi-shield-check"></i> Diskominfo Karanganyar
                        </div>
                        <h1>Sistem Aspirasi dan Pengaduan Masyarakat</h1>
                        <p class="lead">Platform resmi untuk menyampaikan aspirasi dan pengaduan kepada pemerintah daerah. Transparan, mudah, dan dapat dipertanggungjawabkan.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            @auth
                                @if(auth()->user()->isMasyarakat())
                                    <a href="{{ route('masyarakat.reports.create') }}" class="btn btn-primary-custom">
                                        <i class="bi bi-file-earmark-text"></i> Ajukan Pengaduan
                                    </a>
                                    <a href="{{ route('masyarakat.dashboard') }}" class="btn btn-secondary-custom">
                                        <i class="bi bi-search"></i> Lacak Status
                                    </a>
                                @else
                                    <a href="{{ route('masyarakat.reports.create') }}" class="btn btn-primary-custom">
                                        <i class="bi bi-file-earmark-text"></i> Ajukan Pengaduan
                                    </a>
                                    <a href="{{ route('masyarakat.dashboard') }}" class="btn btn-secondary-custom">
                                        <i class="bi bi-search"></i> Lacak Status
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('register') }}" class="btn btn-primary-custom">
                                    <i class="bi bi-file-earmark-text"></i> Ajukan Pengaduan
                                </a>
                                <a href="{{ route('login') }}" class="btn btn-secondary-custom">
                                    <i class="bi bi-search"></i> Lacak Status
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <div class="mockup-screen">
                            <i class="bi bi-laptop"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Bar -->
    <div class="info-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="info-item">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <h6>Respon Cepat</h6>
                        <p>Maksimal 2x24 jam</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="info-item">
                        <i class="bi bi-shield-fill-check"></i>
                        <h6>Data Aman</h6>
                        <p>Privasi terjamin</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-item">
                        <i class="bi bi-graph-up-arrow"></i>
                        <h6>Transparan</h6>
                        <p>Update real-time</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <section>
        <div class="container">
            <div class="section-header text-center">
                <h2>Mengapa Memilih SAPAMAS?</h2>
                <p>Komitmen kami dalam meningkatkan pelayanan publik</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                        <h5>Proses Cepat</h5>
                        <p>Pengaduan Anda akan segera ditindaklanjuti oleh petugas yang berwenang dengan respon maksimal 2x24 jam kerja.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h5>Transparansi Penuh</h5>
                        <p>Setiap laporan tercatat dengan sistem audit trail yang memastikan transparansi dan akuntabilitas dalam setiap proses.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-lock-fill"></i>
                        </div>
                        <h5>Keamanan Data</h5>
                        <p>Data dan identitas Anda dilindungi dengan sistem keamanan tingkat tinggi sesuai standar keamanan pemerintahan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Flow -->
    <section class="flow-bg">
        <div class="container">
            <div class="section-header text-center">
                <h2>Cara Mengajukan Pengaduan</h2>
                <p>Proses yang mudah dan sistematis dalam 4 langkah</p>
            </div>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="flow-step">
                        <div class="step-number">1</div>
                        <h6>Registrasi Akun</h6>
                        <p>Daftar atau login menggunakan akun Anda</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="flow-step">
                        <div class="step-number">2</div>
                        <h6>Isi Formulir</h6>
                        <p>Lengkapi detail pengaduan dan lampiran</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="flow-step">
                        <div class="step-number">3</div>
                        <h6>Verifikasi</h6>
                        <p>Tim akan memverifikasi dan menindaklanjuti</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="flow-step">
                        <div class="step-number">4</div>
                        <h6>Penyelesaian</h6>
                        <p>Pantau progress hingga selesai</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section>
        <div class="container">
            <div class="section-header text-center">
                <h2>Kategori Pengaduan</h2>
                <p>Jenis aspirasi dan pengaduan yang dapat disampaikan</p>
            </div>
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="bi bi-house-door"></i>
                        </div>
                        <h6>Infrastruktur</h6>
                        <p>Jalan, jembatan, fasilitas publik</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="bi bi-tree"></i>
                        </div>
                        <h6>Lingkungan</h6>
                        <p>Kebersihan, sanitasi, sampah</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <h6>Pelayanan Publik</h6>
                        <p>Administrasi dan perizinan</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h6>Sosial & Budaya</h6>
                        <p>Pendidikan, kesehatan, keamanan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section">
        <div class="container">
            <div class="section-header text-center text-white">
                <h2 class="text-white">Statistik Pengaduan</h2>
                <p class="text-white-50">Data pengaduan yang telah ditangani sistem SAPAMAS</p>
            </div>
            <div class="row">
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-box">
                        <span class="stat-number">{{ number_format($totalReports) }}</span>
                        <div class="stat-label">Total Pengaduan</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-box">
                        <span class="stat-number">{{ number_format($completedReports) }}</span>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-box">
                        <span class="stat-number">{{ number_format($inProcessReports) }}</span>
                        <div class="stat-label">Dalam Proses</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-box">
                        <span class="stat-number">{{ $completionRate }}%</span>
                        <div class="stat-label">Tingkat Penyelesaian</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
</body>
</html>