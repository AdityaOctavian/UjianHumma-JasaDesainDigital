<?php
session_start();
// Menghapus semua data session
session_unset();
// Menghancurkan session
session_destroy();
// Mengalihkan pengguna kembali ke halaman utama (Beranda)
header("Location: index.php");
exit();
?>
