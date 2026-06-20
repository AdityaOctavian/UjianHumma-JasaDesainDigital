<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$active_tab = 'login';
if (isset($_GET['tab']) && $_GET['tab'] === 'register') {
    $active_tab = 'register';
}

// Variabel untuk menampilkan modal sukses login via PHP
$login_success = false;

// Memproses Form Login jika di-submit secara POST oleh form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $display_name = isset($_POST['display_name']) ? $_POST['display_name'] : '';

    // login admin
    if ($username === 'admin' && $password === '12345') {
        $_SESSION['is_logged_in'] = true;
        $_SESSION['user'] = 'Admin';
        $login_success = true;
    } elseif (!empty($display_name)) {
        $_SESSION['is_logged_in'] = true;
        $_SESSION['user'] = htmlspecialchars($display_name);
        $login_success = true;
    }
}

include 'includes/header.php';
?>
<!-- login dan regist -->
<section class="form-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <!-- card form gabung -->
                <div class="form-card fade-in">
                    <!-- header -->
                    <ul class="nav nav-tabs nav-justified mb-4" id="authTab" role="tablist"
                        style="border-bottom: 2px solid #E8E8F0;">
                        <!-- tab Login header -->
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab === 'login' ? 'active' : '' ?> fw-semibold py-3"
                                id="login-tab" data-bs-toggle="tab" data-bs-target="#login-pane" type="button"
                                role="tab" aria-controls="login-pane"
                                aria-selected="<?= $active_tab === 'login' ? 'true' : 'false' ?>"
                                style="border-radius: 12px 12px 0 0; font-size: 16px;">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </button>
                        </li>

                        <!-- tab register header -->
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab === 'register' ? 'active' : '' ?> fw-semibold py-3"
                                id="register-tab" data-bs-toggle="tab" data-bs-target="#register-pane" type="button"
                                role="tab" aria-controls="register-pane"
                                aria-selected="<?= $active_tab === 'register' ? 'true' : 'false' ?>"
                                style="border-radius: 12px 12px 0 0; font-size: 16px;">
                                <i class="fas fa-user-plus me-2"></i> Register
                            </button>
                        </li>
                    </ul>

                    <!-- tab panes content -->
                    <div class="tab-content" id="authTabContent">
                        <div class="tab-pane fade <?= $active_tab === 'login' ? 'show active' : '' ?>" id="login-pane"
                            role="tabpanel" aria-labelledby="login-tab">
                            <div class="text-center mb-4">
                                <h3>Masuk Ke Akun DittSign</h3>
                                <p class="text-muted">Masukkan username dan password Anda yang telah terdaftar untuk
                                    memesan jasa desain kami</p>
                            </div>
                            <!-- form login pakai post -->
                            <form id="formLogin" method="POST" action="login.php?tab=login"
                                onsubmit="return prosesLogin()">
                                <!-- penanda login submit -->
                                <input type="hidden" name="login_submit" value="1">
                                <input type="hidden" id="loginDisplayName" name="display_name" value="">

                                <div class="mb-3">
                                    <label for="loginUsername" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="loginUsername" name="username"
                                        placeholder="Masukkan username Anda" required>
                                </div>

                                <div class="mb-3">
                                    <label for="loginPassword" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="loginPassword" name="password"
                                        placeholder="Masukkan password Anda" required>
                                </div>

                                <div id="pesanLogin" style="display: none;" class="alert mb-3"></div>

                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-sign-in-alt me-2"></i> Login Sekarang
                                </button>
                            </form>
                        </div>

                        <!-- panel register -->
                        <div class="tab-pane fade <?= $active_tab === 'register' ? 'show active' : '' ?>"
                            id="register-pane" role="tabpanel" aria-labelledby="register-tab">

                            <div class="text-center mb-4">
                                <h3>Buat Akun Baru</h3>
                                <p class="text-muted">Daftar secara statis untuk melihat data Anda masuk ke tabel</p>
                            </div>

                            <form id="formRegister" onsubmit="return tambahData()">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama"
                                        placeholder="Masukkan nama lengkap Anda" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email"
                                        placeholder="Masukkan alamat email aktif" required>
                                </div>
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username"
                                        placeholder="Buat username baru" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password"
                                        placeholder="Buat password aman" required>
                                </div>
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-section fade-in">
            <div class="section-title" style="margin-top: 50px;">
                <h2>Data Pendaftar</h2>
                <div class="line"></div>
                <p>Data berikut merupakan daftar pendaftar yang telah terdaftar dan ditampilkan di bawah</p>
            </div>
            <div class="table-responsive">
                <!-- Tabel Bootstrap -->
                <table class="table table-striped table-hover" id="tabelUser" style="display: none;">
                    <thead>
                        <tr>
                            <th style="width: 80px;">No</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Username</th>
                        </tr>
                    </thead>
                    <tbody id="bodyTabel">
                    </tbody>
                </table>
            </div>
            <!-- Pesan jika tabel kosong -->
            <p class="text-center text-muted py-4" id="pesanKosong">
                <i class="fas fa-inbox" style="font-size: 40px; display: block; margin-bottom: 10px; color: #ddd;"></i>
                Belum ada data pendaftar. Isi form Register di atas untuk menambahkan data.
            </p>
        </div>

    </div>
</section>
<!-- modal sukses login -->
<div class="modal fade" id="modalLogin" tabindex="-1" aria-labelledby="modalLoginLabel" aria-hidden="true"
    data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; background-color: var(--white);">
            <!-- header -->
            <div class="modal-header"
                style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 20px 20px 0 0; border: none;">
                <h5 class="modal-title" id="modalLoginLabel" style="color: white; font-weight: 600;">
                    <i class="fas fa-check-circle me-2"></i>Login Berhasil!
                </h5>
            </div>
            <div class="modal-body text-center" style="padding: 30px;">
                <i class="fas fa-user-check" style="font-size: 60px; color: var(--primary); margin-bottom: 15px;"></i>
                <h4 style="font-weight: 700; color: var(--dark);">Selamat Datang,
                    <?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : 'User'; ?>!</h4>
                <p class="text-muted">Anda berhasil masuk ke DittSign. Sekarang Anda bisa melakukan pemesanan produk
                    secara langsung.</p>
            </div>
            <div class="modal-footer" style="border: none; justify-content: center; padding-bottom: 25px; gap: 10px;">
                <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                    <a href="cart.php" class="btn btn-submit"
                        style="width: auto; padding: 10px 30px; margin-top: 0; background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
                        <i class="fas fa-shopping-cart me-2"></i> Lanjut ke Keranjang
                    </a>
                <?php endif; ?>
                <a href="index.php" class="btn btn-secondary-custom"
                    style="width: auto; padding: 10px 30px; margin-top: 0; margin-left: 0;">
                    <i class="fas fa-home me-2"></i> Lanjut ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSukses" tabindex="-1" aria-labelledby="modalSuksesLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; background-color: var(--white);">
            <div class="modal-header"
                style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 20px 20px 0 0; border: none;">
                <h5 class="modal-title" id="modalSuksesLabel" style="color: white; font-weight: 600;">
                    <i class="fas fa-check-circle me-2"></i>Registrasi Berhasil!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" style="padding: 30px;">
                <i class="fas fa-check-circle" style="font-size: 60px; color: var(--primary); margin-bottom: 15px;"></i>
                <h4 style="font-weight: 700; color: var(--dark);">Daftar Berhasil!</h4>
                <p class="text-muted">Data registrasi Anda telah berhasil ditangkap secara lokal oleh JavaScript dan
                    dimasukkan ke tabel di bawah. Anda sekarang dapat masuk menggunakan akun ini.</p>
            </div>
            <div class="modal-footer" style="border: none; justify-content: center; padding-bottom: 25px;">
                <button type="button" class="btn btn-submit" data-bs-dismiss="modal"
                    style="width: auto; padding: 10px 30px; margin-top: 0;">
                    <i class="fas fa-thumbs-up me-2"></i> Oke, Mengerti
                </button>
            </div>
        </div>
    </div>
</div>
<?php if ($login_success): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var modalLogin = new bootstrap.Modal(document.getElementById('modalLogin'));
            modalLogin.show();
        });
    </script>
<?php endif; ?>
<?php
include 'includes/footer.php';
?>