<?php
// HEADER.PHP - File header yang di-include di semua halaman
// Memulai session PHP untuk mendeteksi login user
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DittSign - Jasa Design Digital Profesional untuk UMKM. Logo, Company Profile, Stationery, Brosur, Banner, Website Perusahaan, Feed Instagram.">
    <title>DittSign - Jasa Design Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="images/logo.png" alt="DittSign Logo" style="height: 36px; width: auto; margin-right: 8px;">
            DittSign
        </a>

        <!-- Tombol hamburger untuk tampilan HP -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- navbar -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto animate-nav">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="index.php#about">
                        <i class="fas fa-info-circle"></i> About
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="layananDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-briefcase"></i> Layanan Kami
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-animate" aria-labelledby="layananDropdown">
                        <li><a class="dropdown-item" href="detail.php?id=1"><i class="fas fa-pen-nib me-2"></i> Desain Logo Profesional</a></li>
                        <li><a class="dropdown-item" href="detail.php?id=2"><i class="fas fa-id-card me-2"></i> Desain Company Profile</a></li>
                        <li><a class="dropdown-item" href="detail.php?id=3"><i class="fas fa-pencil-alt me-2"></i> Desain Stationery</a></li>
                        <li><a class="dropdown-item" href="detail.php?id=4"><i class="fas fa-file-invoice me-2"></i> Desain Brosur</a></li>
                        <li><a class="dropdown-item" href="detail.php?id=5"><i class="fas fa-image me-2"></i> Desain Banner</a></li>
                        <li><a class="dropdown-item" href="detail.php?id=6"><i class="fas fa-laptop-code me-2"></i> Desain Website Perusahaan</a></li>
                        <li><a class="dropdown-item" href="detail.php?id=7"><i class="fas fa-mobile-alt me-2"></i> Desain Feed Instagram</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="portfolioDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-folder-open"></i> Portfolio
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-animate" aria-labelledby="portfolioDropdown">
                        <li><a class="dropdown-item" href="index.php#testimoni"><i class="fas fa-comments me-2"></i> Testimonial</a></li>
                        <li><a class="dropdown-item" href="index.php#cara-pemesanan"><i class="fas fa-shopping-bag me-2"></i> Cara Pemesanan</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#cta">
                        <i class="fas fa-envelope"></i> Hubungi Kami
                    </a>
                </li>

                <?php
                $cart_count = 0;
                if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                    $cart_count = count($_SESSION['cart']);
                }
                ?>
                <li class="nav-item" style="position: relative;">
                    <a class="nav-link" href="cart.php">
                        <i class="fas fa-shopping-cart"></i> Cart
                        <?php if ($cart_count > 0): ?>
                            <span class="badge rounded-pill bg-danger" style="font-size: 9px; padding: 3px 6px; position: absolute; top: -2px; right: -2px;">
                                <?= $cart_count ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true): ?>
                    <li class="nav-item">
                        <span class="nav-link" style="color: var(--primary) !important; font-weight: 600;">
                            <i class="fas fa-user-circle"></i> Halo, <?= htmlspecialchars($_SESSION['user']) ?>!
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-logout-nav" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-2">
                        <a class="nav-link btn-login-nav" href="login.php?tab=login">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
