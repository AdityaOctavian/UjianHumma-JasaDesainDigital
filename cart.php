<?php
// cart/checkout

// session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// keranjang
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// produk
$produk = array(
    1 => array('nama' => 'Desain Logo Profesional', 'harga' => 'Rp 150.000', 'harga_raw' => 150000, 'kategori' => 'Desain Grafis', 'image' => 'images/designlogo.jpg', 'icon' => 'fas fa-pen-nib'),
    2 => array('nama' => 'Desain Company Profile', 'harga' => 'Rp 150.000', 'harga_raw' => 150000, 'kategori' => 'Desain Grafis', 'image' => 'images/designcompany.jpg', 'icon' => 'fas fa-id-card'),
    3 => array('nama' => 'Desain Stationery', 'harga' => 'Rp 100.000', 'harga_raw' => 100000, 'kategori' => 'Desain Grafis', 'image' => 'images/designstationery.jpg', 'icon' => 'fas fa-pencil-alt'),
    4 => array('nama' => 'Desain Brosur', 'harga' => 'Rp 200.000', 'harga_raw' => 200000, 'kategori' => 'Desain Grafis', 'image' => 'images/designbrosur.jpg', 'icon' => 'fas fa-file-invoice'),
    5 => array('nama' => 'Desain Banner', 'harga' => 'Rp 150.000', 'harga_raw' => 150000, 'kategori' => 'Desain Grafis', 'image' => 'images/designbanner.png', 'icon' => 'fas fa-image'),
    6 => array('nama' => 'Desain Website', 'harga' => 'Rp 700.000', 'harga_raw' => 700000, 'kategori' => 'Desain Digital', 'image' => 'images/designwebsiteanduiux.jpg', 'icon' => 'fas fa-laptop-code'),
    7 => array('nama' => 'Desain Feed Instagram', 'harga' => 'Rp 250.000', 'harga_raw' => 250000, 'kategori' => 'Desain Digital', 'image' => 'images/designfeedig.jpg', 'icon' => 'fas fa-mobile-alt')
);

// aksi
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $produk_id = intval($_POST['produk_id']);
    if (isset($produk[$produk_id])) {
        // cek/produk
        if (!in_array($produk_id, $_SESSION['cart'])) {
            $_SESSION['cart'][] = $produk_id;
        }
    }
    header("Location: cart.php");
    exit();
}

if ($action === 'remove') {
    $produk_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (($key = array_search($produk_id, $_SESSION['cart'])) !== false) {
        unset($_SESSION['cart'][$key]);
        // reindex
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: cart.php");
    exit();
}

if ($action === 'clear') {
    $_SESSION['cart'] = array();
    header("Location: cart.php");
    exit();
}

// header
include 'includes/header.php';
?>

<!-- cart -->
<section class="form-section" style="min-height: 100vh; padding-top: 120px; padding-bottom: 80px;">
    <div class="container">

        <div class="section-title fade-in mb-5">
            <h2>Keranjang Belanja</h2>
            <div class="line"></div>
            <p>Kelola pilihan jasa desain Anda dan selesaikan pemesanan secara instan</p>
        </div>

        <?php if (empty($_SESSION['cart'])): ?>
            <!-- kosong -->
            <div class="text-center py-5 fade-in">
                <div class="mb-4 text-muted">
                    <i class="fas fa-shopping-basket" style="font-size: 80px; color: var(--primary); opacity: 0.5;"></i>
                </div>
                <h4 class="fw-bold text-dark">Keranjang Belanja Kosong</h4>
                <p class="text-muted">Anda belum menambahkan jasa desain apa pun ke dalam keranjang.</p>
                <a href="index.php#layanan" class="btn btn-submit py-3 px-5 mt-3"
                    style="width: auto; display: inline-block;">
                    <i class="fas fa-arrow-left me-2"></i> Lihat Layanan Kami
                </a>
            </div>
        <?php else: ?>
            <!-- isi -->
            <div class="row g-5">

                <!-- daftar -->
                <div class="col-lg-7 fade-in">
                    <div class="card border-0 shadow-sm"
                        style="border-radius: 20px; background: white; border: 1px solid #E8E8F0;">
                        <div class="card-header bg-dark text-white p-4 d-flex justify-content-between align-items-center"
                            style="border-radius: 20px 20px 0 0;">
                            <h5 class="m-0 fw-bold"><i class="fas fa-shopping-cart me-2"></i> Daftar Jasa Pilihan</h5>
                            <a href="cart.php?action=clear" class="btn btn-sm btn-outline-light"
                                onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
                                <i class="fas fa-trash-alt me-1"></i> Kosongkan
                            </a>
                        </div>
                        <div class="card-body p-4">

                            <?php
                            $subtotal = 0;
                            foreach ($_SESSION['cart'] as $id):
                                if (isset($produk[$id])):
                                    $item = $produk[$id];
                                    $subtotal += $item['harga_raw'];
                                    ?>
                                    <!-- item -->
                                    <div class="d-flex align-items-center justify-content-between mb-4 pb-4 border-bottom">
                                        <div class="d-flex align-items-center">
                                            <!-- gambar -->
                                            <div style="width: 80px; height: 80px; overflow: hidden; border-radius: 12px; border: 1px solid #ddd;"
                                                class="me-3">
                                                <img src="<?= $item['image'] ?>" alt="<?= $item['nama'] ?>"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div>
                                                <span class="badge bg-light text-primary mb-1"
                                                    style="font-size: 10px; font-weight: 600; border: 1px solid var(--primary);"><?= $item['kategori'] ?></span>
                                                <h6 class="fw-bold text-dark mb-1"><?= $item['nama'] ?></h6>
                                                <span class="fw-bold text-primary"><?= $item['harga'] ?></span>
                                            </div>
                                        </div>
                                        <!-- hapus -->
                                        <a href="cart.php?action=remove&id=<?= $id ?>" class="btn btn-sm btn-outline-danger"
                                            style="border-radius: 8px;" title="Hapus dari keranjang">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>
                                <?php
                                endif;
                            endforeach;
                            ?>

                             <!-- total -->
                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <h6 class="fw-bold text-dark mb-0">Subtotal Belanja:</h6>
                                <h4 class="fw-bold text-primary mb-0">Rp <?= number_format($subtotal, 0, ',', '.') ?></h4>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- form -->
                <div class="col-lg-5 fade-in">
                    <?php if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true): ?>
                        <div class="card border-0 shadow-lg"
                            style="border-radius: 20px; background: var(--light); border: 1px solid rgba(200, 168, 78, 0.25);">
                            <div class="card-body p-4">
                                <h4 class="mb-3 fw-bold text-dark" style="color: var(--dark) !important;">
                                    <i class="fas fa-file-invoice text-primary me-2"></i> Form Pemesanan
                                </h4>
                                <p class="text-muted mb-4" style="font-size: 13px;">Silakan lengkapi formulir pesanan di bawah
                                    ini untuk membuat invoice pembayaran.</p>

                                <!-- form/post -->
                                <form action="checkout.php" method="POST">
                                    <!-- parameter -->
                                    <input type="hidden" name="produk_id" value="0">

                                    <!-- nama -->
                                    <div class="mb-3">
                                        <label for="nama_pemesan" class="form-label">Nama Lengkap Pemesan</label>
                                        <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan"
                                            placeholder="Masukkan nama lengkap Anda"
                                            value="<?php echo htmlspecialchars($_SESSION['user']); ?>" required>
                                    </div>

                                    <!-- email -->
                                    <div class="mb-3">
                                        <label for="email_pemesan" class="form-label">Alamat Email</label>
                                        <input type="email" class="form-control" id="email_pemesan" name="email_pemesan"
                                            placeholder="Contoh: nama@domain.com" required>
                                    </div>

                                    <!-- whatsapp -->
                                    <div class="mb-3">
                                        <label for="whatsapp" class="form-label">Nomor WhatsApp Pembeli</label>
                                        <input type="tel" class="form-control" id="whatsapp" name="whatsapp"
                                            placeholder="Contoh: 08123456789" required>
                                    </div>

                                    <!-- catatan -->
                                    <div class="mb-3">
                                        <label for="brief" class="form-label">Catatan Brief Desain (Opsional)</label>
                                        <textarea class="form-control" id="brief" name="brief" rows="3"
                                            placeholder="Tulis brief desain (Warna dominan, konsep logo, teks yang ingin ditulis, dll)"></textarea>
                                    </div>

                                    <!-- bayar -->
                                    <div class="mb-4">
                                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran (Simulasi
                                            Gateway)</label>
                                        <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required
                                            style="border-radius: 12px; padding: 12px 18px; border: 2px solid #E8E8F0;">
                                            <option value="" disabled selected>-- Pilih Metode Pembayaran --</option>
                                            <optgroup label="E-Wallet">
                                                <option value="dana">DANA</option>
                                                <option value="gopay">GoPay</option>
                                                <option value="ovo">OVO</option>
                                                <option value="qris">QRIS (Scan Barcode Otomatis)</option>
                                            </optgroup>
                                            <optgroup label="Virtual Account Bank Transfer">
                                                <option value="bca">Bank BCA (Virtual Account)</option>
                                                <option value="bni">Bank BNI (Virtual Account)</option>
                                                <option value="bri">Bank BRI (Virtual Account)</option>
                                            </optgroup>
                                        </select>
                                    </div>

                                    <!-- submit -->
                                    <button type="submit" class="btn btn-submit" style="margin-top: 0;">
                                        <i class="fas fa-check-double me-2"></i> Konfirmasi & Bayar Pesanan
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- login -->
                        <div class="card border-0 shadow-sm text-center p-4"
                            style="border-radius: 20px; background: rgba(200, 168, 78, 0.04); border: 2px dashed rgba(200, 168, 78, 0.4);">
                            <div class="card-body">
                                <i class="fas fa-lock fs-1 text-primary mb-3"></i>
                                <h5 class="fw-bold text-dark">Checkout Terkunci</h5>
                                <p class="text-muted" style="font-size: 14px; line-height: 1.6;">Silakan masuk (login) atau
                                    daftar akun baru terlebih dahulu untuk melanjutkan proses pemesanan.</p>
                                <div class="d-grid gap-2 mt-4">
                                    <a href="login.php?tab=login" class="btn btn-submit" style="margin-top: 0;">
                                        <i class="fas fa-sign-in-alt me-2"></i> Login Sekarang
                                    </a>
                                    <a href="login.php?tab=register" class="btn btn-secondary-custom ms-0">
                                        <i class="fas fa-user-plus me-2"></i> Daftar Akun Baru
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        <?php endif; ?>

    </div>
</section>

<?php
// footer
include 'includes/footer.php';
?>