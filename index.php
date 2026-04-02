<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMA Negeri 1 Maju Jaya - Website Resmi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/images/gedung-sekolah.jpg') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 150px 0;
            text-align: center;
        }
        .feature-icon {
            font-size: 3rem;
            color: #0d6efd;
            margin-bottom: 1rem;
        }
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0;
        }
        .navbar-brand {
            font-weight: 700;
        }
        .program-card {
            transition: transform 0.3s ease;
        }
        .program-card:hover {
            transform: translateY(-5px);
        }
        .contact-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 30px;
        }
        .tentang-img {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
        }
        .tentang-img:hover {
            transform: scale(1.02);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-book-half"></i> SMA NEGERI 1 MAJU JAYA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#program">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#prestasi">Prestasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#kontak">Kontak</a></li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm ms-2" href="login.php">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Selamat Datang di SMA Negeri 1 Maju Jaya</h1>
            <p class="lead mb-4">Mewujudkan Generasi Unggul, Berkarakter, dan Berprestasi</p>
            <a href="index.php#tentang" class="btn btn-primary btn-lg me-2">Pelajari Lebih Lanjut</a>
            <a href="index.php#program" class="btn btn-outline-light btn-lg">Program Unggulan</a>
        </div>
    </section>

    <!-- Tentang Sekolah -->
    <section id="tentang" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">Tentang SMA Negeri 1 Maju Jaya</h2>
                    <p class="lead">SMA Negeri 1 Maju Jaya adalah lembaga pendidikan menengah atas yang berkomitmen untuk memberikan pendidikan berkualitas dan membentuk karakter siswa yang unggul.</p>
                    <p>Dengan fasilitas modern dan tenaga pengajar yang profesional, kami siap mencetak generasi penerus bangsa yang siap menghadapi tantangan global.</p>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5><i class="bi bi-check-circle text-primary"></i> Akreditasi A</h5>
                            <h5><i class="bi bi-check-circle text-primary"></i> Fasilitas Lengkap</h5>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="bi bi-check-circle text-primary"></i> Guru Berpengalaman</h5>
                            <h5><i class="bi bi-check-circle text-primary"></i> Lingkungan Nyaman</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="assets/images/gedung-sekolah.jpg" alt="Gedung SMA Negeri 1 Maju Jaya" class="img-fluid rounded shadow tentang-img">
                </div>
            </div>
        </div>
    </section>

    <!-- Program Unggulan -->
    <section id="program" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Program Unggulan</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card program-card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="bi bi-cpu"></i>
                            </div>
                            <h4 class="card-title">STEM Program</h4>
                            <p class="card-text">Program Science, Technology, Engineering, and Mathematics untuk pengembangan kemampuan sains dan teknologi dengan laboratorium modern.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card program-card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="bi bi-globe"></i>
                            </div>
                            <h4 class="card-title">Bahasa Asing</h4>
                            <p class="card-text">Penguasaan bahasa Inggris, Mandarin, dan Jepang dengan native speaker untuk persiapan studi lanjut dan karir global.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card program-card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="bi bi-heart"></i>
                            </div>
                            <h4 class="card-title">Pendidikan Karakter</h4>
                            <p class="card-text">Pembentukan karakter melalui kegiatan ekstrakurikuler, program leadership, dan pembinaan mental spiritual.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Prestasi -->
    <section id="prestasi" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Prestasi Sekolah</h2>
            <div class="row">
                <div class="col-md-3 text-center mb-4">
                    <div class="border rounded p-4">
                        <i class="bi bi-trophy fs-1 text-warning"></i>
                        <h3 class="mt-2">15+</h3>
                        <p class="mb-0">Juara Olimpiade Nasional</p>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="border rounded p-4">
                        <i class="bi bi-award fs-1 text-primary"></i>
                        <h3 class="mt-2">98%</h3>
                        <p class="mb-0">Kelulusan</p>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="border rounded p-4">
                        <i class="bi bi-graph-up fs-1 text-success"></i>
                        <h3 class="mt-2">85%</h3>
                        <p class="mb-0">Diterima PTN</p>
                    </div>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <div class="border rounded p-4">
                        <i class="bi bi-people fs-1 text-info"></i>
                        <h3 class="mt-2">500+</h3>
                        <p class="mb-0">Siswa Aktif</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Kontak Kami</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="contact-info h-100">
                        <h4 class="mb-4"><i class="bi bi-info-circle"></i> Informasi Kontak</h4>
                        <p><i class="bi bi-geo-alt"></i> <strong>Alamat:</strong><br>Jl. Pendidikan No. 123, Kota Maju Jaya 12345</p>
                        <p><i class="bi bi-telephone"></i> <strong>Telepon:</strong><br>(021) 1234567</p>
                        <p><i class="bi bi-envelope"></i> <strong>Email:</strong><br>info@sman1majujaya.sch.id</p>
                        <p><i class="bi bi-clock"></i> <strong>Jam Operasional:</strong><br>Senin - Jumat: 07:00 - 16:00</p>
                        
                        <h5 class="mt-4">Follow Kami</h5>
                        <div class="d-flex gap-3 mt-3">
                            <a href="https://facebook.com" class="text-white"><i class="bi bi-facebook fs-4"></i></a>
                            <a href="https://instagram.com" class="text-white"><i class="bi bi-instagram fs-4"></i></a>
                            <a href="https://twitter.com" class="text-white"><i class="bi bi-twitter fs-4"></i></a>
                            <a href="https://youtube.com" class="text-white"><i class="bi bi-youtube fs-4"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow">
                        <div class="card-body p-4">
                            <h4 class="card-title mb-4"><i class="bi bi-send"></i> Kirim Pesan</h4>
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nama" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="nama" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" placeholder="Masukkan email" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="subjek" class="form-label">Subjek</label>
                                    <input type="text" class="form-control" id="subjek" placeholder="Masukkan subjek pesan" required>
                                </div>
                                <div class="mb-3">
                                    <label for="pesan" class="form-label">Pesan</label>
                                    <textarea class="form-control" id="pesan" rows="4" placeholder="Tulis pesan Anda di sini..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-send"></i> Kirim Pesan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="bi bi-book-half"></i> SMA Negeri 1 Maju Jaya</h5>
                    <p class="mt-3">Mewujudkan generasi unggul yang berkarakter, berprestasi, dan mampu bersaing di era global.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="index.php#tentang" class="text-white text-decoration-none">Tentang Sekolah</a></li>
                        <li class="mb-2"><a href="index.php#program" class="text-white text-decoration-none">Program Unggulan</a></li>
                        <li class="mb-2"><a href="index.php#prestasi" class="text-white text-decoration-none">Prestasi</a></li>
                        <li class="mb-2"><a href="index.php#kontak" class="text-white text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Lokasi Sekolah</h5>
                    <div class="mt-3">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.800182058274!2d107.61844647501124!3d-6.917230067708192!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e62c2e9950c5%3A0x401e8f1fc28c9a0!2sBandung!5e0!3m2!1sen!2sid!4v1691234567890!5m2!1sen!2sid" 
                            width="100%" 
                            height="150" 
                            style="border:0; border-radius: 8px;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2024 SMA Negeri 1 Maju Jaya. All rights reserved. | Developed with <i class="bi bi-heart-fill text-danger"></i> by Tim IT SMA Negeri 1 Maju Jaya</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>