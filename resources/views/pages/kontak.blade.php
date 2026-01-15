@extends('layouts.public')

@section('title', 'Kontak - SAPAMAS')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">Hubungi Kami</h1>
                <p class="lead text-muted">Kami siap membantu Anda. Jangan ragu untuk menghubungi kami jika ada pertanyaan atau bantuan yang dibutuhkan.</p>
            </div>

            <div class="row mb-5">
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-geo-alt-fill text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="mb-3">Alamat</h5>
                        <p class="text-muted mb-0">
                            Dinas Komunikasi dan Informatika<br>
                            Jl. Pemuda No. 123<br>
                            Karanganyar, Jawa Tengah
                        </p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-telephone-fill text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="mb-3">Telepon</h5>
                        <p class="text-muted mb-0">
                            <strong>Hotline:</strong><br>
                            (021) 1234-5678<br>
                            <small>Senin - Jumat: 08.00 - 16.00 WIB</small>
                        </p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-envelope-fill text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="mb-3">Email</h5>
                        <p class="text-muted mb-0">
                            <strong>Email:</strong><br>
                            info@diskominfo.go.id<br>
                            <small>Respon dalam 1x24 jam</small>
                        </p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h3 class="h4 mb-4"><i class="bi bi-clock-history text-primary"></i> Jam Operasional</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Senin - Jumat</strong></td>
                                    <td>08.00 - 16.00 WIB</td>
                                </tr>
                                <tr>
                                    <td><strong>Sabtu</strong></td>
                                    <td>08.00 - 12.00 WIB</td>
                                </tr>
                                <tr>
                                    <td><strong>Minggu & Hari Libur</strong></td>
                                    <td>Tutup</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> <strong>Catatan:</strong><br>
                                Untuk pengaduan darurat, silakan hubungi hotline atau email kami. 
                                Tim kami akan merespon secepat mungkin.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h3 class="h4 mb-4"><i class="bi bi-chat-dots text-primary"></i> Formulir Kontak</h3>
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek</label>
                            <input type="text" class="form-control" id="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kirim Pesan
                        </button>
                    </form>
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Catatan:</strong> 
                        Formulir ini masih dalam pengembangan. Untuk saat ini, silakan hubungi kami langsung melalui email atau telepon.
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="h4 mb-3"><i class="bi bi-map text-primary"></i> Lokasi Kantor</h3>
                    <div class="bg-light p-4 rounded text-center" style="min-height: 300px;">
                        <i class="bi bi-geo-alt" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">Peta lokasi akan ditampilkan di sini</p>
                        <p class="small text-muted">Jl. Pemuda No. 123, Karanganyar, Jawa Tengah</p>
                    </div>
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="bi bi-info-circle"></i> <strong>Info:</strong> 
                        Integrasi Google Maps dapat ditambahkan untuk menampilkan peta interaktif.
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
                <a href="{{ route('panduan') }}" class="btn btn-primary">
                    <i class="bi bi-book"></i> Lihat Panduan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

