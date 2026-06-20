<?php
// Jika user sudah login (session), tampilkan form checkout.
// Jika belum login, minta user untuk login terlebih dahulu.
include 'includes/header.php';

// Memeriksa status login
$is_logged_in = isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;

// ambil id dari url
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    $id = 1;
}

// product
$produk = array(
    1 => array(
        'nama' => 'Desain Logo Profesional',
        'kategori' => 'Desain Grafis',
        'harga' => 'Rp 150.000',
        'harga_raw' => 150000,
        'deskripsi' => 'Jasa pembuatan logo profesional eksklusif untuk brand bisnis Anda. Logo dirancang khusus berdasarkan riset industri dan nilai brand sehingga memiliki filosofi kuat, mudah diingat, serta tampak profesional di media cetak maupun digital.',
        'icon' => 'fas fa-pen-nib',
        'image' => 'images/designlogo.jpg',
        'fitur' => array(
            '3 Alternatif Konsep Logo awal',
            '5 Kali revisi minor gratis',
            'Masterfile format mentah (AI, SVG, PDF)',
            'Format gambar siap pakai (PNG transparansi, JPG)',
            'Brand guidelines mini (warna & font logo)'
        ),
        'waktu' => '3-4 Hari Kerja'
    ),
    2 => array(
        'nama' => 'Desain Company Profile',
        'kategori' => 'Desain Grafis',
        'harga' => 'Rp 150.000',
        'harga_raw' => 150000,
        'deskripsi' => 'Desain buku profil bisnis (Company Profile) yang elegan dan rapi untuk meningkatkan kredibilitas bisnis Anda saat presentasi di depan klien, investor, atau kebutuhan proposal proyek.',
        'icon' => 'fas fa-id-card',
        'image' => 'images/designcompany.jpg',
        'fitur' => array(
            'Layout booklet hingga 8 halaman',
            'Desain cover depan & belakang premium',
            'Infografis pendukung isi data profil',
            'File siap cetak (CMYK, 300 DPI)',
            'File digital interaktif PDF'
        ),
        'waktu' => '5-7 Hari Kerja'
    ),
    3 => array(
        'nama' => 'Desain Stationery',
        'kategori' => 'Desain Grafis',
        'harga' => 'Rp 100.000',
        'harga_raw' => 100000,
        'deskripsi' => 'Pembuatan paket identitas alat tulis kantor resmi untuk branding bisnis yang konsisten. Membangun citra bisnis profesional saat surat-menyurat dengan partner usaha.',
        'icon' => 'fas fa-pencil-alt',
        'image' => 'images/designstationery.jpg',
        'fitur' => array(
            'Desain Kartu Nama bolak-balik',
            'Desain Kop Surat resmi (Word & PDF)',
            'Desain Amplop surat korporasi',
            'Desain ID Card karyawan',
            'File mentahan editable siap cetak'
        ),
        'waktu' => '2-3 Hari Kerja'
    ),
    4 => array(
        'nama' => 'Desain Brosur',
        'kategori' => 'Desain Grafis',
        'harga' => 'Rp 200.000',
        'harga_raw' => 200000,
        'deskripsi' => 'Jasa layout selebaran brosur lipat tiga (trifold) atau pamflet promosi satu lembar untuk mengiklankan produk fisik, makanan, perumahan, maupun event agar menarik minat pembeli.',
        'icon' => 'fas fa-file-invoice',
        'image' => 'images/designbrosur.jpg',
        'fitur' => array(
            'Desain Brosur Trifold (6 halaman lipatan)',
            'Copywriting dibantu penyusunan pesan marketing',
            '3 Kali revisi gratis',
            'File mentahan format PSD / AI / CDR',
            'Ekspor PDF resolusi cetak'
        ),
        'waktu' => '3 Hari Kerja'
    ),
    5 => array(
        'nama' => 'Desain Banner',
        'kategori' => 'Desain Grafis',
        'harga' => 'Rp 150.000',
        'harga_raw' => 150000,
        'deskripsi' => 'Jasa desain spanduk/banner promosi baik untuk media cetak outdoor (baliho, banner toko, roll up banner) maupun digital banner untuk iklan promosi marketplace atau website.',
        'icon' => 'fas fa-image',
        'image' => 'images/designbanner.png',
        'fitur' => array(
            'Ukuran spanduk custom sesuai permintaan',
            'Layout visual eye-catching dan menonjol',
            '2 Alternatif konsep visual awal',
            'File mentah siap cetak presisi warna tinggi',
            'Free mockup 3D preview banner'
        ),
        'waktu' => '2 Hari Kerja'
    ),
    6 => array(
        'nama' => 'Desain Website',
        'kategori' => 'Desain Digital',
        'harga' => 'Rp 700.000',
        'harga_raw' => 700000,
        'deskripsi' => 'Jasa rancang bangun antarmuka UI/UX website (Landing Page) yang interaktif, modern, responsif untuk desktop & smartphone agar bisnis Anda memiliki reputasi global.',
        'icon' => 'fas fa-laptop-code',
        'image' => 'images/designwebsiteanduiux.jpg',
        'fitur' => array(
            'Desain UI/UX Landing Page 1 Halaman Utama',
            'Prototype interaktif (klik link menu)',
            'Desain responsif mobile (HP) & desktop',
            'Akses file desain mentah via Figma Link',
            'Bonus desain halaman Terima Kasih'
        ),
        'waktu' => '7-10 Hari Kerja'
    ),
    7 => array(
        'nama' => 'Desain Feed Instagram',
        'kategori' => 'Desain Digital',
        'harga' => 'Rp 250.000',
        'harga_raw' => 250000,
        'deskripsi' => 'Paket konten kreatif feed instagram grid layout estetik. Membantu menaikkan visual media sosial bisnis Anda agar tampak seperti dikelola tim sosial media profesional.',
        'icon' => 'fas fa-mobile-alt',
        'image' => 'images/designfeedig.jpg',
        'fitur' => array(
            '9 Desain post grid feed Instagram menyatu',
            '3 Desain template Instagram Story',
            '3 Desain Icon highlight cover sorotan',
            'File siap posting (JPG format)',
            'Akses link template edit di Canva'
        ),
        'waktu' => '4-5 Hari Kerja'
    )
);

// Ambil data produk berdasarkan ID URL, default ke ID 1 jika tidak ada
if (isset($produk[$id])) {
    $item = $produk[$id];
} else {
    $item = $produk[1];
}
?>

<!-- Detail product -->
<section class="detail-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5 fade-in">
                <div class="detail-visual"
                    style="background: none; padding: 0; box-shadow: none; border-radius: 25px; overflow: hidden;">>
                    <div style="position: relative; overflow: hidden; border-radius: 25px; height: 350px;"
                        class="shadow-lg">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['nama']; ?>"
                            class="img-fluid service-img"
                            style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                    </div>
                    <div class="p-4 text-center mt-3"
                        style="background: linear-gradient(135deg, var(--dark), #1a1a2e); border-radius: 20px; color: white; border: 1px solid rgba(255,255,255,0.05);">
                        <i class="<?php echo $item['icon']; ?> fs-2 mb-2"
                            style="display: block; color: var(--primary);"></i>
                        <h4 class="m-0 fw-bold"><?php echo $item['nama']; ?></h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 fade-in">
                <div class="detail-info">
                    <span class="category-badge">
                        <?php echo $item['kategori']; ?>
                    </span>
                    <h1><?php echo $item['nama']; ?></h1>
                    <p class="price"><?php echo $item['harga']; ?></p>
                    <p class="text-muted" style="font-size: 15px; line-height: 1.8;"><?php echo $item['deskripsi']; ?>
                    </p>

                    <h5 style="margin-top: 25px; font-weight: 600; color: var(--dark);">
                        <i class="fas fa-list-check text-primary"></i> Fasilitas Desain yang Didapat:
                    </h5>
                    <ul class="feature-list">
                        <?php
                        foreach ($item['fitur'] as $fitur) {
                            echo '<li><i class="fas fa-check-circle"></i> ' . $fitur . '</li>';
                        }
                        ?>
                    </ul>

                    <p style="margin-top: 20px; font-size: 15px;">
                        <i class="fas fa-clock" style="color: var(--primary);"></i>
                        <strong>Estimasi Pengerjaan:</strong> <?php echo $item['waktu']; ?>
                    </p>

                    <div class="mt-4">
                        <a href="index.php#layanan" class="btn-secondary-custom ms-0">
                            <i class="fas fa-arrow-left"></i> Kembali ke Layanan
                        </a>
                    </div>
                    <hr class="my-5">

                    <!-- keranjang -->
                    <div class="card border-0 shadow-sm"
                        style="border-radius: 20px; background: var(--light); border: 1px solid rgba(200, 168, 78, 0.25);">
                        <div class="card-body p-4 text-center">
                            <h4 class="mb-2 fw-bold text-dark" style="color: var(--dark) !important;">
                                <i class="fas fa-shopping-cart text-primary me-2"></i> Pesan Jasa Desain Ini
                            </h4>
                            <p class="text-muted mb-4" style="font-size: 13.5px;">Tambahkan jasa ini ke keranjang
                                belanja Anda. Anda dapat menggabungkannya dengan jasa desain lainnya dan langsung
                                melakukan pembayaran.</p>

                            <!-- Form Tambah ke Cart -->
                            <form action="cart.php?action=add" method="POST">
                                <input type="hidden" name="produk_id" value="<?php echo $id; ?>">
                                <button type="submit" class="btn btn-submit w-100 py-3"
                                    style="font-size: 16px; font-weight: 600; border-radius: 12px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; color: white; transition: all 0.3s; margin-top: 0;">
                                    <i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang Belanja
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div style="margin-top: 80px;">
            <div class="section-title">
                <h2>Layanan DittSign Lainnya</h2>
                <div class="line"></div>
            </div>

            <div class="row g-4">
                <?php
                // Loop menampilkan jasa lain selain yang sedang dilihat
                foreach ($produk as $key => $p) {
                    if ($key != $id) {
                        echo '
                        <div class="col-md-6 col-lg-4">
                            <div class="service-card fade-in">
                                <span class="badge-category">' . $p['kategori'] . '</span>
                                <div class="service-img-wrapper" style="height: 150px; overflow: hidden; border-radius: 12px; margin-bottom: 15px;">
                                    <img src="' . $p['image'] . '" alt="' . $p['nama'] . '" class="service-img" style="width:100%; height:100%; object-fit:cover; transition: transform 0.5s ease;">
                                </div>
                                <h5>' . $p['nama'] . '</h5>
                                <div class="harga">' . $p['harga'] . '</div>
                                <a href="detail.php?id=' . $key . '" class="btn btn-detail">
                                    <i class="fas fa-arrow-right"></i> Detail & Order
                                </a>
                            </div>
                        </div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</section>

<?php
include 'includes/footer.php';
?>