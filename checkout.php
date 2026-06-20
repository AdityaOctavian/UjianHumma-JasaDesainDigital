<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// login
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php?tab=login");
    exit();
}

// post
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['produk_id'])) {
    header("Location: index.php");
    exit();
}

// data
$produk_id = intval($_POST['produk_id']);
$nama_pemesan = htmlspecialchars($_POST['nama_pemesan']);
$email_pemesan = htmlspecialchars($_POST['email_pemesan']);
$whatsapp = htmlspecialchars($_POST['whatsapp']);
$brief = htmlspecialchars($_POST['brief']);
$metode_pembayaran = htmlspecialchars($_POST['metode_pembayaran']);

// produk
$produk = array(
    1 => array('nama' => 'Desain Logo Profesional', 'harga' => 'Rp 150.000', 'harga_raw' => 150000, 'icon' => 'fas fa-pen-nib'),
    2 => array('nama' => 'Desain Company Profile', 'harga' => 'Rp 150.000', 'harga_raw' => 150000, 'icon' => 'fas fa-id-card'),
    3 => array('nama' => 'Desain Stationery', 'harga' => 'Rp 100.000', 'harga_raw' => 100000, 'icon' => 'fas fa-pencil-alt'),
    4 => array('nama' => 'Desain Brosur', 'harga' => 'Rp 200.000', 'harga_raw' => 200000, 'icon' => 'fas fa-file-invoice'),
    5 => array('nama' => 'Desain Banner', 'harga' => 'Rp 150.000', 'harga_raw' => 150000, 'icon' => 'fas fa-image'),
    6 => array('nama' => 'Desain Website', 'harga' => 'Rp 700.000', 'harga_raw' => 700000, 'icon' => 'fas fa-laptop-code'),
    7 => array('nama' => 'Desain Feed Instagram', 'harga' => 'Rp 250.000', 'harga_raw' => 250000, 'icon' => 'fas fa-mobile-alt')
);

// item
$items = array();
$total_harga_raw = 0;

if ($produk_id === 0) {
    // keranjang
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        header("Location: index.php");
        exit();
    }
    // ambil/produk
    foreach ($_SESSION['cart'] as $id) {
        if (isset($produk[$id])) {
            $items[] = $produk[$id];
            $total_harga_raw += $produk[$id]['harga_raw'];
        }
    }
    // kosongkan/keranjang
    $_SESSION['cart'] = array();
} else {
    // checkout
    if (isset($produk[$produk_id])) {
        $items[] = $produk[$produk_id];
        $total_harga_raw = $produk[$produk_id]['harga_raw'];
    } else {
        $items[] = $produk[1];
        $total_harga_raw = $produk[1]['harga_raw'];
    }
}

// biaya
$biaya_admin = 4500;
$kode_unik = rand(100, 999);
$total_bayar = $total_harga_raw + $biaya_admin + $kode_unik;

// order
$order_id = "ORD-" . date("Ymd") . "-" . rand(1000, 9999);

// simpan/session
$nama_items_array = array_map(function ($i) {
    return $i['nama']; }, $items);
$nama_produk_string = implode(', ', $nama_items_array);

$_SESSION['orders'][] = array(
    'order_id' => $order_id,
    'produk' => $nama_produk_string,
    'nama' => $nama_pemesan,
    'email' => $email_pemesan,
    'total' => $total_bayar,
    'status' => 'Pending'
);

// header
include 'includes/header.php';
?>

<!-- checkout -->
<section class="form-section">
    <div class="container">

        <div class="section-title fade-in">
            <h2>Simulasi Payment Gateway</h2>
            <div class="line"></div>
            <p>Selesaikan pembayaran invoice Anda menggunakan metode pembayaran yang dipilih</p>
        </div>

        <div class="row g-5 justify-content-center">

            <!-- invoice -->
            <div class="col-lg-5 fade-in">
                <div class="card border-0 shadow-sm"
                    style="border-radius: 20px; background: white; border: 1px solid #E8E8F0;">
                    <div class="card-header bg-dark text-white p-4" style="border-radius: 20px 20px 0 0;">
                        <h5 class="m-0 fw-bold"><i class="fas fa-file-invoice-dollar me-2"></i> Rincian Invoice</h5>
                        <small class="opacity-75">ID Order: <?php echo $order_id; ?></small>
                    </div>
                    <div class="card-body p-4">

                        <!-- rincian/produk -->
                        <h6 class="fw-bold text-dark mb-3"><i class="fas fa-cubes text-primary me-2"></i> Jasa yang
                            Dipesan:</h6>
                        <?php foreach ($items as $item): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white p-2 rounded-3 me-3"
                                    style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                    <i class="<?php echo $item['icon']; ?> fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 14px;"><?php echo $item['nama']; ?>
                                    </h6>
                                    <small class="text-muted">Harga: Rp
                                        <?php echo number_format($item['harga_raw'], 0, ',', '.'); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <hr>

                        <!-- rincian/harga -->
                        <div class="invoice-summary py-2">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal Jasa</span>
                                <span class="fw-semibold text-dark">Rp
                                    <?php echo number_format($total_harga_raw, 0, ',', '.'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Biaya Administrasi Gateway</span>
                                <span class="fw-semibold text-dark">Rp
                                    <?php echo number_format($biaya_admin, 0, ',', '.'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Kode Unik Transaksi</span>
                                <span class="fw-semibold text-warning">+Rp <?php echo $kode_unik; ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <h5 class="fw-bold text-dark mb-0">Total Tagihan</h5>
                                <h4 class="fw-bold text-primary mb-0" id="tagihan-amount">Rp
                                    <?php echo number_format($total_bayar, 0, ',', '.'); ?></h4>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- pelanggan -->
                        <div class="customer-info">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-user-tie text-primary me-2"></i>
                                Informasi Pemesan</h6>
                            <p class="mb-1" style="font-size: 14px;"><strong>Nama:</strong> <?php echo $nama_pemesan; ?>
                            </p>
                            <p class="mb-1" style="font-size: 14px;"><strong>Email:</strong>
                                <?php echo $email_pemesan; ?></p>
                            <p class="mb-1" style="font-size: 14px;"><strong>WhatsApp:</strong> <?php echo $whatsapp; ?>
                            </p>
                            <?php if ($brief): ?>
                                <p class="mb-0" style="font-size: 14px;"><strong>Brief Desain:</strong>
                                    "<?php echo $brief; ?>"</p>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>

            <!-- bayar -->
            <div class="col-lg-6 fade-in">
                <!-- card -->
                <div class="card border-0 shadow-lg" id="payment-card"
                    style="border-radius: 20px; background: white; border: 2px solid var(--primary);">

                    <div class="card-body p-4 text-center">
                        <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-shield-alt text-success me-2"></i> DittSign
                            Secure Payment</h4>

                        <!-- simulasi -->
                        <div id="payment-gateways-container" class="py-3 mb-4">

                            <!-- qris -->
                            <?php if ($metode_pembayaran === 'qris'): ?>
                                <div id="gate-qris">
                                    <div class="p-3 border rounded-4 bg-light mb-3"
                                        style="max-width: 280px; margin: 0 auto;">
                                        <h5 class="fw-bold mb-1" style="color: #112F53;"><i
                                                class="fas fa-qrcode text-primary"></i> QRIS</h5>
                                        <small class="text-muted d-block mb-3">Scan barcode di bawah dengan e-wallet apa
                                            saja</small>

                                        <!-- qris/gambar -->
                                        <img src="images/QRIS.png" alt="QRIS Barcode"
                                            style="width: 180px; height: 180px; border: 6px solid #fff; background: #fff; border-radius: 8px; object-fit: contain;"
                                            class="shadow-sm">

                                        <!-- qris/timer -->
                                        <div class="mt-3 fs-5 fw-bold text-danger">
                                            <i class="fas fa-hourglass-half"></i> <span id="qris-timer">05:00</span>
                                        </div>
                                    </div>
                                    <p class="text-muted" style="font-size: 13px;">Buka aplikasi DANA, Gopay, OVO, LinkAja,
                                        atau Mobile Banking Anda, scan QR Code di atas, dan klik Bayar.</p>
                                </div>

                                <!-- ewallet -->
                            <?php elseif (in_array($metode_pembayaran, ['dana', 'gopay', 'ovo'])): ?>
                                <div id="gate-ewallet" class="p-3 border rounded-4 bg-light text-start"
                                    style="max-width: 420px; margin: 0 auto;">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="badge text-uppercase bg-primary p-2 fs-6" style="min-width: 80px;">
                                            <?php echo $metode_pembayaran; ?>
                                        </span>
                                        <span class="ms-3 text-dark fw-bold">E-Wallet Direct Payment</span>
                                    </div>

                                    <!-- ewallet/form -->
                                    <div class="mb-3">
                                        <label for="ewallet-phone" class="form-label text-dark fw-semibold"
                                            style="font-size: 13px;">Nomor Handphone Terdaftar</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-2"
                                                style="border-right: none;">+62</span>
                                            <input type="tel" class="form-control border-2" id="ewallet-phone"
                                                value="<?php echo substr($whatsapp, 1); ?>"
                                                placeholder="Masukkan nomor handphone" style="border-left: none;">
                                        </div>
                                        <small class="text-muted" style="font-size: 12px; display: block; margin-top: 5px;">
                                            Kami akan mengirimkan notifikasi konfirmasi transaksi langsung ke aplikasi
                                            <?php echo strtoupper($metode_pembayaran); ?> Anda.
                                        </small>
                                    </div>
                                </div>

                                <!-- va -->
                            <?php else: ?>
                                <?php
                                // Pilih kode bank
                                $prefix = "8830";
                                $bank_name = strtoupper($metode_pembayaran);
                                if ($metode_pembayaran === 'bca') {
                                    $prefix = "8001";
                                } elseif ($metode_pembayaran === 'bni') {
                                    $prefix = "8277";
                                } elseif ($metode_pembayaran === 'bri') {
                                    $prefix = "8077";
                                }

                                // VA Number acak namun terstruktur
                                $va_number = $prefix . rand(100000000000, 999999999999);
                                ?>
                                <div id="gate-bank" class="p-3 border rounded-4 bg-light text-start mb-3"
                                    style="max-width: 450px; margin: 0 auto;">
                                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                                        <h5 class="fw-bold text-dark mb-0"><i
                                                class="fas fa-university text-primary me-2"></i> BANK
                                            <?php echo $bank_name; ?></h5>
                                        <span class="badge bg-secondary">Virtual Account</span>
                                    </div>

                                    <!-- va/nomor -->
                                    <div class="mb-3">
                                        <label class="text-muted mb-1" style="font-size: 12px; font-weight: 500;">NOMOR
                                            VIRTUAL ACCOUNT</label>
                                        <div class="d-flex align-items-center">
                                            <h4 class="fw-bold text-dark mb-0 me-2" id="va-number"
                                                style="letter-spacing: 1px;"><?php echo $va_number; ?></h4>
                                            <button class="btn btn-sm btn-outline-primary" onclick="copyVA()"
                                                title="Salin VA">
                                                <i class="fas fa-copy"></i> Salin
                                            </button>
                                        </div>
                                        <div id="copy-success-msg" class="text-success mt-1"
                                            style="display: none; font-size: 12px; font-weight: 600;">
                                            <i class="fas fa-check-circle"></i> Nomor VA berhasil disalin!
                                        </div>
                                    </div>

                                    <!-- va/nama -->
                                    <div class="mb-2">
                                        <label class="text-muted mb-0" style="font-size: 12px;">NAMA VIRTUAL ACCOUNT</label>
                                        <p class="fw-semibold text-dark mb-0">DittSign - <?php echo $nama_pemesan; ?></p>
                                    </div>

                                    <!-- va/langkah -->
                                    <div class="mt-3 pt-2 border-top">
                                        <label class="text-muted mb-1" style="font-size: 12px; font-weight: 600;">PANDUAN
                                            TRANSAKSI:</label>
                                        <ol class="text-muted ps-3 mb-0" style="font-size: 12px; line-height: 1.6;">
                                            <li>Masukkan Kartu ATM atau buka aplikasi Mobile/Internet Banking Anda.</li>
                                            <li>Pilih menu <strong>Transfer</strong> -> <strong>Ke Virtual Account</strong>.
                                            </li>
                                            <li>Masukkan kode VA <strong><?php echo $va_number; ?></strong>.</li>
                                            <li>Pastikan total nominal tagihan sesuai dengan invoice di samping.</li>
                                        </ol>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>

                        <!-- tombol/bayar -->
                        <button class="btn btn-submit py-3 btn-lg border-0" onclick="simulasikanBayar()"
                            style="background: linear-gradient(135deg, #28a745, #20c997); margin-top: 0; border-radius: 15px; box-shadow: 0 10px 25px rgba(40,167,69,0.3);">
                            <i class="fas fa-check-circle me-2"></i> Pembayaran Sukses
                        </button>

                    </div>
                </div>

                <!-- sukses -->
                <div class="card border-0 shadow-lg" id="receipt-card"
                    style="display: none; border-radius: 20px; background: white; border: 2px solid #28a745;">
                    <div class="card-body p-5 text-center">

                        <!-- sukses/animasi -->
                        <div class="success-checkmark-wrapper mb-4">
                            <div class="success-icon-custom">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>

                        <h3 class="fw-bold text-success mb-2">Pembayaran Berhasil!</h3>
                        <p class="text-muted mb-4">Invoice Anda telah lunas dibayar. Detail transaksi telah
                            terverifikasi secara instan.</p>

                        <!-- nota -->
                        <div class="text-start p-4 bg-light rounded-4 border mb-4" style="font-size: 14px;">
                            <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i
                                    class="fas fa-receipt text-success me-2"></i> NOTA PEMBAYARAN</h6>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Nomor Order:</div>
                                <div class="col-7 fw-bold text-dark"><?php echo $order_id; ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Jasa Desain:</div>
                                <div class="col-7 fw-bold text-primary">
                                    <?php
                                    echo htmlspecialchars($nama_produk_string);
                                    ?>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Nama Pembeli:</div>
                                <div class="col-7 fw-semibold text-dark"><?php echo $nama_pemesan; ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Metode Bayar:</div>
                                <div class="col-7 text-uppercase fw-semibold text-dark">
                                    <?php echo $metode_pembayaran; ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5 text-muted">Status Tagihan:</div>
                                <div class="col-7"><span class="badge bg-success"><i class="fas fa-check"></i>
                                        LUNAS</span></div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-5 fw-bold text-dark">Jumlah Bayar:</div>
                                <div class="col-7 fw-bold text-success" style="font-size: 16px;">Rp
                                    <?php echo number_format($total_bayar, 0, ',', '.'); ?></div>
                            </div>
                        </div>

                        <!-- tombol/navigasi -->
                        <div class="d-grid gap-2">
                            <a href="index.php" class="btn btn-submit py-3"
                                style="background: var(--dark); border-radius: 12px;">
                                <i class="fas fa-home me-2"></i> Kembali ke Beranda
                            </a>
                            <a href="index.php#layanan" class="btn py-3"
                                style="border-radius: 12px; font-weight: 600; border: 2px solid var(--primary); color: var(--primary); background: transparent; transition: all 0.3s;"
                                onmouseover="this.style.background='var(--primary)';this.style.color='var(--dark)'"
                                onmouseout="this.style.background='transparent';this.style.color='var(--primary)'">
                                <i class="fas fa-shopping-basket me-2"></i> Pesan Jasa Lainnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- js -->
<script>
    // timer/qris
    <?php if ($metode_pembayaran === 'qris'): ?>
        var timerElement = document.getElementById('qris-timer');
        var totalSeconds = 300; // 5 menit

        var countdown = setInterval(function () {
            var minutes = Math.floor(totalSeconds / 60);
            var seconds = totalSeconds % 60;

            // format/timer
            if (seconds < 10) seconds = '0' + seconds;
            if (minutes < 10) minutes = '0' + minutes;

            timerElement.innerHTML = minutes + ':' + seconds;

            if (totalSeconds <= 0) {
                clearInterval(countdown);
                timerElement.innerHTML = "EXPIRED";
                timerElement.className = "mt-3 fs-5 fw-bold text-dark";
            }
            totalSeconds--;
        }, 1000);
    <?php endif; ?>

    // va/salin
    function copyVA() {
        var vaText = document.getElementById('va-number').innerText;

        // clipboard
        navigator.clipboard.writeText(vaText).then(function () {
            var msg = document.getElementById('copy-success-msg');
            msg.style.display = 'block';

            // sembunyikan/notif
            setTimeout(function () {
                msg.style.display = 'none';
            }, 3000);
        });
    }

    // proses pembayaran
    function simulasikanBayar() {
        // stop timer
        <?php if ($metode_pembayaran === 'qris'): ?>
            clearInterval(countdown);
        <?php endif; ?>

        // update tampilan
        document.getElementById('payment-card').style.display = 'none';

        // tampilkan/nota
        var receipt = document.getElementById('receipt-card');
        receipt.style.display = 'block';

        // scroll/nota
        receipt.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
</script>
<?php
// footer
include 'includes/footer.php';
?>