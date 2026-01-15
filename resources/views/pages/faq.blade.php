@extends('layouts.public')

@section('title', 'FAQ - SAPAMAS')

@section('content')
<div class="container py-5">
    <div class="col-lg-10 mx-auto">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-primary mb-3">Frequently Asked Questions (FAQ)</h1>
            <p class="lead text-muted">Temukan jawaban untuk pertanyaan yang sering diajukan tentang SAPAMAS</p>
        </div>

        <div class="accordion mb-4" id="faqAccordion">
            <!-- FAQ 1 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Apa itu SAPAMAS?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        <strong>SAPAMAS</strong> (Sistem Aspirasi dan Pengaduan Masyarakat) adalah platform digital 
                        yang dikembangkan oleh Dinas Komunikasi dan Informatika untuk memfasilitasi komunikasi 
                        antara masyarakat dengan pemerintah daerah dalam menyampaikan aspirasi dan pengaduan. 
                        Sistem ini memungkinkan masyarakat untuk melaporkan berbagai permasalahan dengan mudah, 
                        transparan, dan dapat dilacak.
                    </div>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Bagaimana cara mendaftar di SAPAMAS?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Untuk mendaftar di SAPAMAS:
                        <ol>
                            <li>Klik tombol <strong>"Masuk"</strong> di pojok kanan atas</li>
                            <li>Pilih tab <strong>"Daftar"</strong> atau klik <strong>"Belum punya akun? Daftar"</strong></li>
                            <li>Isi formulir dengan data yang valid (nama, email, password)</li>
                            <li>Klik <strong>"Daftar"</strong> untuk menyelesaikan registrasi</li>
                        </ol>
                        Setelah mendaftar, Anda dapat langsung login dan mulai menggunakan sistem.
                    </div>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Berapa lama waktu respon untuk pengaduan?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Pengaduan akan ditanggapi maksimal <strong>2x24 jam kerja</strong> setelah diterima. 
                        Admin akan memverifikasi pengaduan terlebih dahulu, kemudian menugaskan petugas yang sesuai 
                        untuk menangani pengaduan tersebut. Anda dapat melacak status pengaduan kapan saja melalui dashboard.
                    </div>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Apakah data saya aman dan privasi terjaga?
                    </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Ya, semua data dilindungi dengan sistem keamanan tingkat tinggi sesuai standar keamanan pemerintahan. 
                        Informasi pribadi Anda tidak akan dibagikan kepada pihak ketiga tanpa persetujuan Anda. 
                        Sistem menggunakan enkripsi untuk melindungi data sensitif dan memiliki audit trail untuk 
                        memastikan transparansi dan akuntabilitas.
                    </div>
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Kategori pengaduan apa saja yang bisa dilaporkan?
                    </button>
                </h2>
                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Anda dapat melaporkan pengaduan dalam kategori berikut:
                        <ul>
                            <li><strong>Infrastruktur:</strong> Jalan, jembatan, fasilitas publik</li>
                            <li><strong>Lingkungan:</strong> Kebersihan, sanitasi, sampah</li>
                            <li><strong>Pelayanan Publik:</strong> Administrasi dan perizinan</li>
                            <li><strong>Sosial & Budaya:</strong> Pendidikan, kesehatan, keamanan</li>
                        </ul>
                        Jika kategori yang Anda cari tidak ada, pilih kategori yang paling mendekati atau hubungi admin.
                    </div>
                </div>
            </div>

            <!-- FAQ 6 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Bagaimana cara melacak status pengaduan saya?
                    </button>
                </h2>
                <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Untuk melacak status pengaduan:
                        <ol>
                            <li>Login ke akun Anda</li>
                            <li>Masuk ke dashboard</li>
                            <li>Klik pada pengaduan yang ingin dilacak</li>
                            <li>Lihat detail status dan timeline penanganan</li>
                        </ol>
                        Status pengaduan akan diperbarui secara real-time. Anda juga akan mendapat notifikasi 
                        ketika ada update pada pengaduan Anda.
                    </div>
                </div>
            </div>

            <!-- FAQ 7 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Apa arti dari setiap status pengaduan?
                    </button>
                </h2>
                <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Status pengaduan memiliki arti sebagai berikut:
                        <ul>
                            <li><span class="badge bg-secondary">Diajukan</span> - Pengaduan baru saja dikirim dan menunggu verifikasi</li>
                            <li><span class="badge bg-info">Terverifikasi</span> - Pengaduan telah diverifikasi oleh admin dan siap ditangani</li>
                            <li><span class="badge bg-warning">Sedang Diproses</span> - Pengaduan sedang ditangani oleh petugas yang ditugaskan</li>
                            <li><span class="badge bg-success">Selesai</span> - Pengaduan telah selesai ditangani dan ditutup</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- FAQ 8 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Bagaimana jika saya lupa password?
                    </button>
                </h2>
                <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Jika Anda lupa password, silakan hubungi admin melalui:
                        <ul>
                            <li>Email: <strong>info@diskominfo.go.id</strong></li>
                            <li>Telepon: <strong>(021) 1234-5678</strong></li>
                            <li>Atau datang langsung ke kantor Dinas Komunikasi dan Informatika</li>
                        </ul>
                        Admin akan membantu Anda untuk reset password setelah verifikasi identitas.
                    </div>
                </div>
            </div>

            <!-- FAQ 9 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Apakah saya bisa mengajukan lebih dari satu pengaduan?
                    </button>
                </h2>
                <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Ya, Anda dapat mengajukan lebih dari satu pengaduan. Setiap pengaduan akan ditangani secara terpisah 
                        dan memiliki nomor tiket sendiri. Pastikan setiap pengaduan memiliki informasi yang lengkap dan jelas 
                        untuk mempermudah proses penanganan.
                    </div>
                </div>
            </div>

            <!-- FAQ 10 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Apakah saya bisa melihat pengaduan yang diajukan oleh orang lain?
                    </button>
                </h2>
                <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Untuk menjaga privasi, Anda hanya dapat melihat pengaduan yang Anda ajukan sendiri. 
                        Namun, pengaduan yang sudah diverifikasi dan selesai dapat dipublikasikan secara anonim 
                        untuk meningkatkan transparansi (tanpa menampilkan data pribadi pelapor).
                    </div>
                </div>
            </div>

            <!-- FAQ 11 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq11">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Apakah ada biaya untuk menggunakan SAPAMAS?
                    </button>
                </h2>
                <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Tidak, SAPAMAS adalah layanan gratis untuk seluruh masyarakat. Tidak ada biaya pendaftaran, 
                        pengajuan pengaduan, atau biaya lainnya. Sistem ini disediakan oleh pemerintah daerah 
                        sebagai bagian dari pelayanan publik.
                    </div>
                </div>
            </div>

            <!-- FAQ 12 -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq12">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        Bagaimana jika pengaduan saya tidak ditangani dengan baik?
                    </button>
                </h2>
                <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Jika Anda merasa pengaduan tidak ditangani dengan baik, Anda dapat:
                        <ul>
                            <li>Memberikan feedback melalui sistem setelah pengaduan selesai</li>
                            <li>Menghubungi admin melalui email atau telepon</li>
                            <li>Mengajukan komplain atau klarifikasi melalui sistem</li>
                        </ul>
                        Setiap feedback akan ditinjau untuk perbaikan sistem dan pelayanan.
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-body p-4 text-center">
                <h3 class="h5 mb-3">Masih Ada Pertanyaan?</h3>
                <p class="text-muted mb-3">Jika pertanyaan Anda belum terjawab, jangan ragu untuk menghubungi kami.</p>
                <a href="{{ route('kontak') }}" class="btn btn-primary me-2">
                    <i class="bi bi-envelope"></i> Hubungi Kami
                </a>
                <a href="{{ route('panduan') }}" class="btn btn-outline-primary">
                    <i class="bi bi-book"></i> Lihat Panduan
                </a>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection

