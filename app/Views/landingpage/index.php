<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DIFO.COM - Service HP & Laptop Padang</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="servis hp, servis laptop, reparasi handphone, reparasi laptop, padang" name="keywords">
    <meta content="Layanan servis HP dan laptop terbaik dan terpercaya di Padang" name="description">

    <!-- Favicon -->
    <link src="<?= base_url() ?>img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <style>
        .map-container {
            position: relative;
            width: 100%;
            height: 450px;
            margin: 20px 0;
        }
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .map-info {
            background: rgba(255,255,255,0.95);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <div class="container-fluid bg-primary text-white d-none d-lg-flex wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-3">
            <div class="d-flex align-items-center">
                <a href="/">
                    <h2 class="text-white fw-bold m-0">DIFO.COM</h2>
                </a>
                <div class="ms-auto d-flex align-items-center">
                    <small class="ms-4"><i class="fa fa-map-marker-alt me-3"></i>Jl. Singgalang 1 No. 2A</small>
                    <small class="ms-4"><i class="fa fa-phone-alt me-3"></i>089531934568</small>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid bg-white sticky-top wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <nav class="navbar navbar-expand-lg bg-white navbar-light p-lg-0">
                <a href="/" class="navbar-brand d-lg-none">
                    <h1 class="fw-bold m-0">DIFO COM</h1>
                </a>
                <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav">
                        <a href="/" class="nav-item nav-link active">Home</a>
                        <a href="#about" class="nav-item nav-link">Tentang</a>
                        <a href="#service" class="nav-item nav-link">Layanan</a>
                        <a href="#maps" class="nav-item nav-link">Lokasi</a>
                        <a href="#contact" class="nav-item nav-link">Kontak</a>
                        <a href="/login" class="nav-item nav-link">Login</a>
                    </div>

                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-6 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1">
                    <img class="img-fluid" src="img/carousel-6.jpg" alt="Image">
                </button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1" aria-label="Slide 2">
                    <img class="img-fluid" src="img/carousel-7.jpg" alt="Image">
                </button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="2" aria-label="Slide 3">
                    <img class="img-fluid" src="img/carousel-8.jpg" alt="Image">
                </button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/carousel-6.jpg" alt="Image">
                    <div class="carousel-caption">
                        <h1 class="display-1 text-uppercase text-white mb-4 animated zoomIn">Servis HP Terbaik
                        </h1>
                        <a href="#" class="btn btn-primary py-3 px-4">Hubungi Kami</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/carousel-7.jpg" alt="Image">
                    <div class="carousel-caption">
                        <h1 class="display-1 text-uppercase text-white mb-4 animated zoomIn">Servis Laptop Profesional
                        </h1>
                        <a href="#" class="btn btn-primary py-3 px-4">Hubungi Kami</a>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/carousel-8.jpg" alt="Image">
                    <div class="carousel-caption">
                        <h1 class="display-1 text-uppercase text-white mb-4 animated zoomIn">Teknisi Berpengalaman
                        </h1>
                        <a href="#" class="btn btn-primary py-3 px-4">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    <!-- Carousel End -->


    <!-- About Start -->
    <div class="container-fluid pt-6 pb-6" id="about">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="about-img">
                        <img class="img-fluid w-100" src="img/carousel-5.jpg" alt="Technician repairing device">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <h1 class="display-6 text-uppercase mb-4">Solusi Reparasi HP & Laptop Terbaik di Padang</h1>
                    <p class="mb-4">DIFO COM adalah pusat layanan perbaikan HP dan laptop terpercaya di Padang. Dengan
                        teknisi berpengalaman dan peralatan modern, kami siap menangani berbagai masalah pada perangkat
                        elektronik Anda dengan cepat dan profesional.</p>
                    <div class="row g-5 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 btn-xl-square bg-light me-3">
                                    <i class="fa fa-users-cog fa-2x text-primary"></i>
                                </div>
                                <h5 class="lh-base text-uppercase mb-0">Teknisi Ahli & Berpengalaman</h5>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 btn-xl-square bg-light me-3">
                                    <i class="fa fa-tachometer-alt fa-2x text-primary"></i>
                                </div>
                                <h5 class="lh-base text-uppercase mb-0">Layanan Cepat & Terpercaya</h5>
                            </div>
                        </div>
                    </div>
                    <p><i class="fa fa-check-square text-primary me-3"></i>Suku cadang asli dan berkualitas</p>
                    <p><i class="fa fa-check-square text-primary me-3"></i>Konsultasi gratis sebelum perbaikan</p>
                    <div class="border border-5 border-primary p-4 text-center mt-4">
                        <h4 class="lh-base text-uppercase mb-0">Kami menerima semua merek HP dan Laptop dengan harga
                            bersaing</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Features Start -->
    <div class="container-fluid pt-6 pb-6" >
        <div class="container pt-4">
            <div class="row g-0 feature-row wow fadeIn" data-wow-delay="0.1s">
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.3s">
                    <div class="feature-item border h-100">
                        <div class="feature-icon btn-xxl-square bg-primary mb-4 mt-n4">
                            <i class="fa fa-wrench fa-2x text-white"></i>
                        </div>
                        <div class="p-5 pt-0">
                            <h5 class="text-uppercase mb-3">Perbaikan Hardware</h5>
                            <p>Perbaikan komponen elektronik, penggantian layar, baterai, dan komponen lainnya dengan
                                suku cadang berkualitas.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.4s">
                    <div class="feature-item border h-100">
                        <div class="feature-icon btn-xxl-square bg-primary mb-4 mt-n4">
                            <i class="fa fa-dollar-sign fa-2x text-white"></i>
                        </div>
                        <div class="p-5 pt-0">
                            <h5 class="text-uppercase">Harga Terjangkau</h5>
                            <p>Biaya servis yang kompetitif dan transparan tanpa biaya tersembunyi. Konsultasi dan
                                diagnosa gratis.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.5s">
                    <div class="feature-item border h-100">
                        <div class="feature-icon btn-xxl-square bg-primary mb-4 mt-n4">
                            <i class="fa fa-laptop-code fa-2x text-white"></i>
                        </div>
                        <div class="p-5 pt-0">
                            <h5 class="text-uppercase">Software & OS</h5>
                            <p>Install ulang OS, perbaikan software, penghapusan virus/malware, dan backup data penting
                                Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.6s">
                    <div class="feature-item border h-100">
                        <div class="feature-icon btn-xxl-square bg-primary mb-4 mt-n4">
                            <i class="fa fa-tools fa-2x text-white"></i>
                        </div>
                        <div class="p-5 pt-0">
                            <h5 class="text-uppercase">Peralatan Modern</h5>
                            <p>Menggunakan alat diagnostik dan perbaikan terbaru untuk memastikan hasil servis yang
                                optimal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


    <!-- Features Start -->

    <!-- Features End -->


    <!-- Service Start -->
    <div class="container-fluid service pt-6 pb-6" id="service">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="display-6 text-uppercase mb-5">Layanan Servis HP & Laptop Terpercaya</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid" src="img/service-9.jpg" alt="Screen Repair"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">Ganti Layar</h5>
                                <p>Perbaikan dan penggantian layar retak atau rusak untuk semua merek HP dan laptop.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid" src="img/service-10.jpg" alt="Battery Replacement"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">Ganti Baterai</h5>
                                <p>Solusi untuk baterai cepat habis, tidak bisa dicas, atau masalah baterai lainnya.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid" src="img/service-13.jpg" alt="OS Installation"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">Install Ulang OS</h5>
                                <p>Install ulang sistem operasi Windows, macOS, Linux, Android, dan iOS untuk performa
                                    optimal.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid" src="img/service-16.jpg" alt="Data Recovery"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">Pemulihan Data</h5>
                                <p>Menyelamatkan dan memulihkan data penting dari perangkat yang rusak atau terinfeksi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid" src="img/service-11.jpg" alt="Motherboard Repair"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">Servis Motherboard</h5>
                                <p>Perbaikan motherboard rusak, penggantian IC, dan solusi permasalahan hardware tingkat
                                    lanjut.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid" src="img/service-14.jpg" alt="Water Damage"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">Kerusakan Air</h5>
                                <p>Penanganan perangkat yang terkena air atau cairan dengan teknologi pembersihan
                                    khusus.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid" src="img/service-15.jpg" alt="Network Issues"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">Masalah Jaringan</h5>
                                <p>Solusi untuk masalah WiFi, Bluetooth, dan konektivitas jaringan lainnya pada
                                    perangkat Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item">
                        <div class="service-inner pb-5">
                            <img class="img-fluid" src="img/service-17.jpg" alt="Performance Upgrade"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="service-text px-5 pt-4">
                                <h5 class="text-uppercase">Upgrade Performa</h5>
                                <p>Peningkatan RAM, penyimpanan, dan komponen lain untuk meningkatkan kecepatan
                                    perangkat.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->

    <!-- Google Maps Start -->
    <div class="container-fluid pt-6 pb-6" id="maps">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="display-6 text-uppercase mb-4">Lokasi Kami</h1>
                <p class="mb-5">Temukan lokasi DIFO.COM dengan mudah menggunakan peta di bawah ini. Kami berada di pusat kota Padang untuk kemudahan akses Anda.</p>
            </div>
            <div class="row g-5">
                <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6640582738247!2d100.35089137475146!3d-0.9147238990782896!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b92f96fbe39f%3A0xb70ec38850c0a67d!2sDIFO%2C%20Jl.%20Singgalang%20I%20No.2a%2C%20Gn.%20Pangilun%2C%20Kec.%20Padang%20Utara%2C%20Kota%20Padang%2C%20Sumatera%20Barat%2025172!5e0!3m2!1sen!2sid!4v1707123456789!5m2!1sen!2sid" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="map-info">
                        <h4 class="text-uppercase mb-4">Informasi Lokasi</h4>
                        <div class="d-flex align-items-start mb-4">
                            <div class="btn-lg-square bg-primary me-3">
                                <i class="bi bi-geo-alt text-white fs-4"></i>
                            </div>
                            <div>
                                <h6 class="text-uppercase mb-2">Alamat Lengkap</h6>
                                <p class="mb-0">Jl. Singgalang I No.2A<br>Gunung Pangilun, Padang Utara<br>Kota Padang, Sumatera Barat 25172</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <div class="btn-lg-square bg-primary me-3">
                                <i class="bi bi-telephone text-white fs-4"></i>
                            </div>
                            <div>
                                <h6 class="text-uppercase mb-2">Nomor Telepon</h6>
                                <p class="mb-0">089531934568</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4">
                            <div class="btn-lg-square bg-primary me-3">
                                <i class="bi bi-clock text-white fs-4"></i>
                            </div>
                            <div>
                                <h6 class="text-uppercase mb-2">Jam Operasional</h6>
                                <p class="mb-0">Senin - Sabtu: 10.00 - 22.00<br>Minggu: Tutup</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start">
                            <div class="btn-lg-square bg-primary me-3">
                                <i class="bi bi-car-front text-white fs-2"></i>
                            </div>
                            <div>
                                <h6 class="text-uppercase mb-2">Akses Transportasi</h6>
                                <p class="mb-0">Mudah dijangkau dengan kendaraan pribadi dan transportasi umum</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="https://www.google.com/maps/place/DIFO,+Jl.+Singgalang+I+No.2a,+Gn.+Pangilun,+Kec.+Padang+Utara,+Kota+Padang,+Sumatera+Barat+25172/data=!4m2!3m1!1s0x2fd4b92f96fbe39f:0xb70ec38850c0a67d" 
                           target="_blank" 
                           class="btn btn-primary py-3 px-4 w-100">
                            <i class="bi bi-arrow-up-right-circle me-2"></i>Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Google Maps End -->


    <!-- Appointment Start -->
    <div class="container-fluid appoinment mt-6 mb-6 py-5 wow fadeIn" data-wow-delay="0.1s" id="contact">
        <div class="container pt-5">
            <div class="row gy-5 gx-0">
                <div class="col-lg-6 pe-lg-5 wow fadeIn" data-wow-delay="0.3s">
                    <h1 class="display-6 text-uppercase text-white mb-4">Kami Menyelesaikan Perbaikan Tepat Waktu
                    </h1>
                    <p class="text-white mb-5 wow fadeIn" data-wow-delay="0.4s">Jadwalkan servis HP atau laptop Anda
                        sekarang dan dapatkan estimasi waktu dan biaya perbaikan secara gratis. Pengerjaan cepat dengan
                        hasil maksimal adalah prioritas kami.</p>
                    <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.5s">
                        <div class="btn-lg-square bg-white">
                            <i class="bi bi-geo-alt text-dark fs-3"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-white text-uppercase">Alamat Kami</h6>
                            <span class="text-white">Jl. Singgalang 1 No.2A, Gunung Pangilun, Padang</span>
                        </div>
                    </div>
                    <hr class="bg-body">
                    <div class="d-flex align-items-start wow fadeIn" data-wow-delay="0.6s">
                        <div class="btn-lg-square bg-white">
                            <i class="bi bi-clock text-dark fs-3"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-white text-uppercase">Jam Operasional</h6>
                            <span class="text-white">Senin-Sabtu 10.00-22.00, Minggu Tutup</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Appointment End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark footer py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase text-light mb-4">Alamat Kami</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>Jl. Singgalang 1 No.2A <br>Gunung Pangilun, Padang</p>
                    <p class="mb-2"><i class="fa fa-phone-alt text-primary me-3"></i>089531934568</p>
                    <div class="d-flex pt-3">
                        <a class="btn btn-square btn-light me-2" href=""><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase text-light mb-4">Tautan Cepat</h5>
                    <a class="btn btn-link" href="#about">Tentang kami</a>
                    <a class="btn btn-link" href="#contact">Kontak Kita</a>
                    <a class="btn btn-link" href="#service">Layanan Kami</a>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase text-light mb-4">Gallery</h5>
                    <div class="row g-2">
                        <div class="col-4">
                            <div class="gallery-item" style="height: 80px; overflow: hidden;">
                                <img class="img-fluid w-100 h-100" src="img/service-10.jpg" alt="Gallery Image"
                                    style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="gallery-item" style="height: 80px; overflow: hidden;">
                                <img class="img-fluid w-100 h-100" src="img/service-11.jpg" alt="Gallery Image"
                                    style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="gallery-item" style="height: 80px; overflow: hidden;">
                                <img class="img-fluid w-100 h-100" src="img/service-9.jpg" alt="Gallery Image"
                                    style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="gallery-item" style="height: 80px; overflow: hidden;">
                                <img class="img-fluid w-100 h-100" src="img/service-13.jpg" alt="Gallery Image"
                                    style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="gallery-item" style="height: 80px; overflow: hidden;">
                                <img class="img-fluid w-100 h-100" src="img/service-14.jpg" alt="Gallery Image"
                                    style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="gallery-item" style="height: 80px; overflow: hidden;">
                                <img class="img-fluid w-100 h-100" src="img/service-15.jpg" alt="Gallery Image"
                                    style="object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Copyright Start -->
    <div class="container-fluid text-body copyright py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="fw-semi-bold" href="">Difo.Com Service</a>, All Right Reserved.
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>