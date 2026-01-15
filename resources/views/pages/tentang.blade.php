@extends('layouts.public')

@section('title', 'Tentang Kami - SAPAMAS')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="mb-4">
                <h1 class="display-5 fw-bold text-primary mb-3">Tentang SAPAMAS</h1>
                <p class="lead text-muted">Sistem Aspirasi dan Pengaduan Masyarakat</p>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Apa itu SAPAMAS?</h2>
                    <p class="mb-3">
                        <strong>SAPAMAS</strong> (Sistem Aspirasi dan Pengaduan Masyarakat) adalah platform digital 
                        yang dikembangkan oleh Dinas Komunikasi dan Informatika untuk memfasilitasi komunikasi 
                        antara masyarakat dengan pemerintah daerah dalam menyampaikan aspirasi dan pengaduan.
                    </p>
                    <p class="mb-0">
                        Sistem ini dirancang untuk meningkatkan transparansi, akuntabilitas, dan efisiensi 
                        dalam menangani berbagai permasalahan yang dihadapi masyarakat.
                    </p>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Visi & Misi</h2>
                    <h5 class="mb-2">Visi</h5>
                    <p class="mb-3">
                        Menjadi platform terdepan dalam pelayanan publik yang transparan, responsif, 
                        dan berorientasi pada kepuasan masyarakat.
                    </p>
                    <h5 class="mb-2">Misi</h5>
                    <ul>
                        <li>Menyediakan platform yang mudah diakses dan digunakan oleh seluruh lapisan masyarakat</li>
                        <li>Memastikan setiap pengaduan ditangani dengan cepat dan tepat sasaran</li>
                        <li>Meningkatkan transparansi dalam proses penanganan pengaduan</li>
                        <li>Membangun sistem yang akuntabel dan dapat dipertanggungjawabkan</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Keunggulan SAPAMAS</h2>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-lightning-charge-fill text-primary fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-1">Respon Cepat</h6>
                                    <p class="small text-muted mb-0">Pengaduan ditangani maksimal 2x24 jam kerja</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-shield-check text-primary fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-1">Data Aman</h6>
                                    <p class="small text-muted mb-0">Privasi dan keamanan data terjamin</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-eye text-primary fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-1">Transparan</h6>
                                    <p class="small text-muted mb-0">Proses penanganan dapat dilacak secara real-time</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-graph-up-arrow text-primary fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-1">Akuntabel</h6>
                                    <p class="small text-muted mb-0">Setiap proses tercatat dalam audit trail</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Tim Kami</h2>
                    <p class="mb-3">
                        SAPAMAS dikelola oleh tim profesional dari Dinas Komunikasi dan Informatika 
                        yang berkomitmen untuk memberikan pelayanan terbaik kepada masyarakat.
                    </p>
                    <p class="mb-0">
                        Tim kami terdiri dari berbagai divisi yang bekerja sama untuk memastikan 
                        setiap pengaduan ditangani dengan baik dan tepat waktu.
                    </p>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
                <a href="{{ route('kontak') }}" class="btn btn-primary">
                    <i class="bi bi-envelope"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

