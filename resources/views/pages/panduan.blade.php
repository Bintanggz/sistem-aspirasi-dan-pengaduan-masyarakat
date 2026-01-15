@extends('layouts.public')

@section('title', 'Panduan Penggunaan - SAPAMAS')

@section('content')
<div class="container py-5">
    <div class="col-lg-10 mx-auto">
        <div class="mb-4 text-center">
            <h1 class="display-5 fw-bold text-primary mb-3">Panduan Penggunaan SAPAMAS</h1>
            <p class="lead text-muted">Ikuti langkah-langkah berikut untuk menggunakan sistem dengan mudah</p>
        </div>

        <!-- Langkah 1 -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.5rem; font-weight: bold;">1</div>
                    <h3 class="h4 mb-0 ms-3">Registrasi Akun</h3>
                </div>
                <p class="mb-2">Untuk mulai menggunakan SAPAMAS, Anda perlu membuat akun terlebih dahulu:</p>
                <ol>
                    <li>Klik tombol <strong>"Masuk"</strong> di pojok kanan atas</li>
                    <li>Pilih tab <strong>"Daftar"</strong> atau klik <strong>"Belum punya akun? Daftar"</strong></li>
                    <li>Isi formulir registrasi dengan data yang valid:
                        <ul>
                            <li>Nama lengkap</li>
                            <li>Email aktif</li>
                            <li>Password (minimal 8 karakter)</li>
                        </ul>
                    </li>
                    <li>Klik <strong>"Daftar"</strong> untuk menyelesaikan registrasi</li>
                </ol>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> <strong>Tips:</strong> Gunakan email yang aktif karena akan digunakan untuk notifikasi penting.
                </div>
            </div>
        </div>

        <!-- Langkah 2 -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.5rem; font-weight: bold;">2</div>
                    <h3 class="h4 mb-0 ms-3">Login ke Sistem</h3>
                </div>
                <p class="mb-2">Setelah memiliki akun, login ke sistem:</p>
                <ol>
                    <li>Klik tombol <strong>"Masuk"</strong> di pojok kanan atas</li>
                    <li>Masukkan email dan password yang telah didaftarkan</li>
                    <li>Klik <strong>"Masuk"</strong></li>
                    <li>Anda akan diarahkan ke dashboard</li>
                </ol>
            </div>
        </div>

        <!-- Langkah 3 -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.5rem; font-weight: bold;">3</div>
                    <h3 class="h4 mb-0 ms-3">Mengajukan Pengaduan</h3>
                </div>
                <p class="mb-2">Untuk mengajukan pengaduan baru:</p>
                <ol>
                    <li>Dari dashboard, klik tombol <strong>"Ajukan Pengaduan Baru"</strong> atau menu <strong>"Buat Pengaduan"</strong></li>
                    <li>Lengkapi formulir pengaduan:
                        <ul>
                            <li><strong>Judul:</strong> Ringkasan singkat masalah yang dilaporkan</li>
                            <li><strong>Kategori:</strong> Pilih kategori yang sesuai (Infrastruktur, Lingkungan, Pelayanan Publik, atau Sosial & Budaya)</li>
                            <li><strong>Lokasi:</strong> Alamat atau lokasi kejadian</li>
                            <li><strong>Deskripsi:</strong> Jelaskan masalah secara detail dan jelas</li>
                            <li><strong>Upload Bukti:</strong> Unggah foto atau dokumen pendukung (opsional tapi sangat disarankan)</li>
                        </ul>
                    </li>
                    <li>Klik <strong>"Kirim Pengaduan"</strong></li>
                    <li>Anda akan mendapat nomor tiket pengaduan untuk tracking</li>
                </ol>
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle"></i> <strong>Penting:</strong> Pastikan informasi yang diberikan akurat dan lengkap untuk mempermudah proses penanganan.
                </div>
            </div>
        </div>

        <!-- Langkah 4 -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.5rem; font-weight: bold;">4</div>
                    <h3 class="h4 mb-0 ms-3">Melacak Status Pengaduan</h3>
                </div>
                <p class="mb-2">Anda dapat melacak status pengaduan kapan saja:</p>
                <ol>
                    <li>Masuk ke dashboard</li>
                    <li>Klik pada pengaduan yang ingin dilacak</li>
                    <li>Lihat detail status dan timeline penanganan</li>
                </ol>
                <p class="mb-2"><strong>Status Pengaduan:</strong></p>
                <ul>
                    <li><span class="badge bg-secondary">Diajukan</span> - Pengaduan baru saja dikirim</li>
                    <li><span class="badge bg-info">Terverifikasi</span> - Pengaduan telah diverifikasi oleh admin</li>
                    <li><span class="badge bg-warning">Sedang Diproses</span> - Pengaduan sedang ditangani oleh petugas</li>
                    <li><span class="badge bg-success">Selesai</span> - Pengaduan telah selesai ditangani</li>
                </ul>
            </div>
        </div>

        <!-- FAQ Singkat -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h3 class="h4 mb-3"><i class="bi bi-question-circle text-primary"></i> Pertanyaan Umum</h3>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Berapa lama waktu respon untuk pengaduan?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Pengaduan akan ditanggapi maksimal 2x24 jam kerja setelah diterima. Admin akan memverifikasi dan menugaskan petugas yang sesuai.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Apakah data saya aman?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, semua data dilindungi dengan sistem keamanan tingkat tinggi. Informasi pribadi tidak akan dibagikan kepada pihak ketiga tanpa persetujuan Anda.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Bagaimana jika saya lupa password?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Hubungi admin melalui halaman kontak atau email info@diskominfo.go.id untuk reset password.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="btn btn-outline-primary me-2">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
            <a href="{{ route('faq') }}" class="btn btn-primary">
                <i class="bi bi-question-circle"></i> Lihat FAQ Lengkap
            </a>
        </div>
    </div>
</div>
@endsection

