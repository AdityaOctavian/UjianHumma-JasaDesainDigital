<?php
// Portfolio, Cara Pemesanan, Testimoni, CTA
include 'includes/header.php';
?>
<section class="hero-section" id="beranda">
    <img src="images/backgroundheader.png" alt="DittSign Studio" class="hero-bg-image">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="row align-items-center" style="min-height: 100vh;">
            <div class="col-lg-7">
                <p class="hero-subtitle fade-in">Upgrade Brand, Mulai dari Desain</p>
                <!-- headline -->
                <h1 class="fade-in">
                    Jasa <span>Desain Digital</span><br>
                    Profesional untuk Bisnis<br>
                    Yang Serius Scale Up
                </h1>

                <div class="hero-badges fade-in">
                    <div class="hero-badge-item">
                        <div class="badge-check"><i class="fas fa-check"></i></div>
                        <span>Kreativitas Tanpa Batas untuk Brand Anda</span>
                    </div>
                    <div class="hero-badge-item">
                        <div class="badge-check"><i class="fas fa-check"></i></div>
                        <span>Sejak 2026</span>
                    </div>
                </div>

                <div class="fade-in">
                    <a href="#layanan" class="btn-primary-custom">
                        <i class="fas fa-eye me-2"></i> Lihat Paket
                    </a>
                    <a href="login.php" class="btn-secondary-custom">
                        <i class="fas fa-comments me-2"></i> Konsul Sekarang
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="about-section py-5" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Kolom Kiri Visual / Ilustrasi -->
            <div class="col-lg-6 order-2 order-lg-1 text-center">
                <div class="about-img-container fade-in">
                    <img src="images/about.png" alt="Tentang DittSign" class="img-fluid rounded-4 shadow-lg"
                        style="max-height: 380px; width: 100%; object-fit: cover;">
                </div>
            </div>

            <div class="col-lg-6 order-1 order-lg-2">
                <div class="section-title text-start fade-in mb-4">
                    <h2>Tentang DittSign</h2>
                    <div class="line ms-0"></div>
                </div>
                <p class="lead fade-in text-muted" style="font-size: 15px;">
                    DittSign adalah agensi studio desain digital modern yang berfokus membantu para pelaku usaha UMKM
                    untuk menaikkan kelas brand produk mereka.
                </p>
                <p class="fade-in text-muted" style="font-size: 14px;">
                    Kami meyakini bahwa tampilan visual (branding) yang profesional dan berkarakter adalah kunci sukses
                    utama agar produk Anda dilirik oleh pasar. Dengan layanan desainer berpengalaman, kami siap membantu
                    mewujudkan ide kreatif Anda menjadi karya desain digital berkualitas tinggi.
                </p>

                <div class="row mt-4 g-3 fade-in">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fs-4 me-3" style="color: var(--primary);"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Desain Eksklusif</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fs-4 me-3" style="color: var(--primary);"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Harga Ekonomis</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--  Layanan product -->
<section class="services-section" id="layanan">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Layanan Jasa Kami</h2>
            <div class="line"></div>
            <p>Pilihan solusi desain digital kreatif dan bersahabat untuk menyempurnakan tampilan visual usaha UMKM Anda
            </p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="service-card fade-in">
                    <span class="badge-category">Desain Grafis</span>
                    <div class="service-img-wrapper">
                        <img src="images/designlogo.jpg" alt="Desain Logo Profesional" class="service-img">
                    </div>
                    <div class="service-card-body">
                        <h5>Desain Logo Profesional</h5>
                        <p>Desain logo ikonik dan eksklusif yang mewakili visi-misi identitas bisnis Anda agar mudah
                            diingat pelanggan.</p>
                        <div class="harga">Rp 150.000</div>
                        <a href="detail.php?id=1" class="btn btn-detail">
                            <i class="fas fa-arrow-right me-1"></i> Detail & Order
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card fade-in">
                    <span class="badge-category">Desain Grafis</span>
                    <div class="service-img-wrapper">
                        <img src="images/designcompany.jpg" alt="Desain Company Profile" class="service-img">
                    </div>
                    <div class="service-card-body">
                        <h5>Desain Company Profile</h5>
                        <p>Pembuatan layout booklet identitas korporat yang elegan dan informatif untuk meyakinkan
                            investor.</p>
                        <div class="harga">Rp 150.000</div>
                        <a href="detail.php?id=2" class="btn btn-detail">
                            <i class="fas fa-arrow-right me-1"></i> Detail & Order
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card fade-in">
                    <span class="badge-category">Desain Grafis</span>
                    <div class="service-img-wrapper">
                        <img src="images/designstationery.jpg" alt="Desain Stationery" class="service-img">
                    </div>
                    <div class="service-card-body">
                        <h5>Desain Stationery</h5>
                        <p>Paket desain kartu nama, kop surat, amplop, dan notebook dengan branding resmi DittSign.</p>
                        <div class="harga">Rp 100.000</div>
                        <a href="detail.php?id=3" class="btn btn-detail">
                            <i class="fas fa-arrow-right me-1"></i> Detail & Order
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card fade-in">
                    <span class="badge-category">Desain Grafis</span>
                    <div class="service-img-wrapper">
                        <img src="images/designbrosur.jpg" alt="Desain Brosur" class="service-img">
                    </div>
                    <div class="service-card-body">
                        <h5>Desain Brosur</h5>
                        <p>Desain brosur lipat tiga (trifold) promosi produk UMKM dengan tata letak yang menarik dan
                            rapi.</p>
                        <div class="harga">Rp 200.000</div>
                        <a href="detail.php?id=4" class="btn btn-detail">
                            <i class="fas fa-arrow-right me-1"></i> Detail & Order
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card fade-in">
                    <span class="badge-category">Desain Grafis</span>
                    <div class="service-img-wrapper">
                        <img src="images/designbanner.png" alt="Desain Banner" class="service-img">
                    </div>
                    <div class="service-card-body">
                        <h5>Desain Banner</h5>
                        <p>Banner promosi digital (Instagram/Website) dan spanduk cetak (x-banner) resolusi tinggi.</p>
                        <div class="harga">Rp 150.000</div>
                        <a href="detail.php?id=5" class="btn btn-detail">
                            <i class="fas fa-arrow-right me-1"></i> Detail & Order
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card fade-in">
                    <span class="badge-category">Desain Digital</span>
                    <div class="service-img-wrapper">
                        <img src="images/designwebsiteanduiux.jpg" alt="Desain Website" class="service-img">
                    </div>
                    <div class="service-card-body">
                        <h5>Desain Website</h5>
                        <p>Rancangan UI/UX landing page modern, mobile-friendly, dan interaktif agar bisnis Anda diakui
                            dunia.</p>
                        <div class="harga">Rp 700.000</div>
                        <a href="detail.php?id=6" class="btn btn-detail">
                            <i class="fas fa-arrow-right me-1"></i> Detail & Order
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card fade-in">
                    <span class="badge-category">Desain Digital</span>
                    <div class="service-img-wrapper">
                        <img src="images/designfeedig.jpg" alt="Desain Feed Instagram" class="service-img">
                    </div>
                    <div class="service-card-body">
                        <h5>Desain Feed Instagram</h5>
                        <p>Penyusunan template mikro-blok instagram grid feed estetik untuk menaikkan engagement
                            followers.</p>
                        <div class="harga">Rp 250.000</div>
                        <a href="detail.php?id=7" class="btn btn-detail">
                            <i class="fas fa-arrow-right me-1"></i> Detail & Order
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="media-section" id="portfolio">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Karya Desain DittSign</h2>
            <div class="line"></div>
            <p>Portofolio pengerjaan visual terbaik dari tim desainer kreatif DittSign</p>
        </div>

        <!-- Grid Gambar Portfolio -->
        <div class="row g-4">
            <div class="col-md-6 fade-in">
                <img src="images/portofoliokaryadesignpamflet.png" alt="Portfolio Desain Pamflet DittSign"
                    class="img-fluid">
            </div>
            <div class="col-md-6 fade-in">
                <img src="images/portofoliokaryadesignspmb.png" alt="Portfolio Desain SPMB DittSign" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<section class="ordering-steps-section py-5" id="cara-pemesanan">
    <div class="container">
        <div class="section-title fade-in">
            <h2>Alur Cara Pemesanan</h2>
            <div class="line"></div>
            <p>Hanya 4 langkah mudah untuk mulai memesan desain digital impian Anda</p>
        </div>
        <div class="row g-4 justify-content-center">

            <div class="col-sm-6 col-md-3">
                <div class="step-card fade-in text-center p-4" style="height: 100%;">
                    <div class="step-icon mb-3"
                        style="width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                        1
                    </div>
                    <h5 class="fw-bold" style="color: var(--dark); font-size: 15px;">Buat Akun / Login</h5>
                    <p class="text-muted" style="font-size: 13px; line-height: 1.6;">Daftarkan diri Anda atau masuk ke
                        akun yang sudah terdaftar untuk mulai memesan.</p>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="step-card fade-in text-center p-4" style="height: 100%;">
                    <div class="step-icon mb-3"
                        style="width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                        2
                    </div>
                    <h5 class="fw-bold" style="color: var(--dark); font-size: 15px;">Pilih Jasa Desain</h5>
                    <p class="text-muted" style="font-size: 13px; line-height: 1.6;">Cari jenis jasa desain yang Anda
                        inginkan di daftar menu layanan utama kami.</p>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="step-card fade-in text-center p-4" style="height: 100%;">
                    <div class="step-icon mb-3"
                        style="width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                        3
                    </div>
                    <h5 class="fw-bold" style="color: var(--dark); font-size: 15px;">Checkout & Isi Form</h5>
                    <p class="text-muted" style="font-size: 13px; line-height: 1.6;">Klik order, isi form WhatsApp,
                        deskripsi brief desain, serta metode pembayaran.</p>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="step-card fade-in text-center p-4" style="height: 100%;">
                    <div class="step-icon mb-3"
                        style="width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700;">
                        4
                    </div>
                    <h5 class="fw-bold" style="color: var(--dark); font-size: 15px;">Bayar & Selesai</h5>
                    <p class="text-muted" style="font-size: 13px; line-height: 1.6;">Bayar via e-wallet (DANA, Gopay,
                        OVO, QRIS) atau Bank VA. Desain langsung kami garap!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonial-section" id="testimoni">
    <div class="container">

        <div class="section-title fade-in">
            <h2 style="color: white;">Apa Kata Mereka?</h2>
            <div class="line"></div>
            <p style="color: rgba(255,255,255,0.45);">Testimoni jujur dari pelanggan setia DittSign</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="testimonial-card fade-in">
                    <div class="avatar">A</div>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>"Desain logo dari DittSign sangat profesional dan memuaskan! Bisnis kue saya jadi lebih dikenal
                        berkat logo baru yang modern."</p>
                    <h6 id="dani_emas">Ahmad Dhani Fahrezi</h6>
                    <small>Pemilik Toko Kue Manis</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card fade-in">
                    <div class="avatar">A</div>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>"Template feed instagram dari DittSign luar biasa! Penjualan online batik saya meningkat pesat
                        karena tampilan media sosial jadi lebih rapi."</p>
                    <h6>Akbar Ainur Rohman</h6>
                    <small>Owner Batik Nusantara</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card fade-in">
                    <div class="avatar">A</div>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <p>"Mendesain kop surat dan kartu nama bisnis di DittSign sangat cepat pengerjaannya. Harganya pas
                        di kantong UMKM."</p>
                    <h6>Alfian Surya</h6>
                    <small>Pemilik Kopi Nusantara</small>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="cta-section" id="cta">
    <div class="container">
        <div class="fade-in">
            <h2>Siap Membuat Bisnis Anda Tampil Beda?</h2>
            <p>Konsultasi gratis untuk kebutuhan desain digital bisnis UMKM Anda bersama DittSign sekarang juga!</p>
            <a href="login.php" class="btn-cta">
                Mulai Sekarang <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<a href="https://wa.me/6285707333106" target="_blank" class="whatsapp-float" title="Chat WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<?php
include 'includes/footer.php';
?>