# 📌 DOKUMENTASI WEBSITE DITTSIGN STUDIO - JASA DESAIN DIGITAL

Website **DittSign Studio** adalah sebuah aplikasi web multipage interaktif yang dirancang khusus untuk mempromosikan dan mengelola pemesanan berbagai jenis jasa desain digital untuk kebutuhan pelaku usaha UMKM. Website ini didesain menggunakan konsep **Premium Dark Theme** dengan perpaduan warna **Emas (Gold)** sebagai aksen utama untuk memberikan kesan modern, bersih, mewah, dan profesional.

---

## 🚀 Fitur Utama & Tampilan Website

Website DittSign memiliki berbagai fitur utama dan alur tampilan interaktif sebagai berikut:
1. **Halaman Utama (Beranda / `index.php`)**:
   - **Hero Section**: Dilengkapi visual background menarik, tagline utama, serta tombol pintas "Lihat Paket" dan "Konsul Sekarang".
   - **Tentang Kami (About Section)**: Penjelasan mengenai profil agensi DittSign Studio dan komitmennya membantu UMKM.
   - **Layanan Jasa (Services Section)**: Menampilkan 7 kategori kartu (cards) layanan desain grafis dan digital.
   - **Portofolio**: Galeri karya desain yang telah diselesaikan.
   - **Alur Pemesanan**: Panduan langkah demi langkah interaktif bagi pelanggan untuk melakukan pemesanan.
   - **Testimoni**: Review positif dari pelanggan dengan visual inisial avatar.
   - **Hubungi Kami (CTA)**: Bagian kontak untuk mempermudah komunikasi langsung.
2. **Detail Layanan Dinamis (`detail.php`)**:
   - Menampilkan detail lengkap produk (deskripsi, daftar fitur checklist, estimasi waktu pengerjaan, dan harga) secara dinamis menggunakan parameter HTTP GET berdasarkan ID produk dari URL (contoh: `detail.php?id=3`).
   - Menyediakan form order/checkout bagi pengguna yang sudah melakukan login.
3. **Keranjang Belanja (`cart.php`)**:
   - Mengelola sistem penampungan item pesanan secara sementara dengan memanfaatkan penyimpanan session. Pengguna dapat menambahkan beberapa jasa sekaligus, melihat total harga, atau menghapus item dari keranjang.
4. **Konfirmasi Pembayaran & Pemesanan (`checkout.php`)**:
   - Rincian akhir belanjaan, penghitungan total harga otomatis, metode pembayaran transfer bank dan QRIS, serta tombol pemesanan terintegrasi langsung dengan WhatsApp API melalui pesan teks otomatis.
5. **Autentikasi & Log Pendaftar (`login.php` & `register.php`)**:
   - Form masuk (Login) dan form pendaftaran (Register) akun baru yang diwadahi dalam sistem Tabs Bootstrap yang interaktif.
   - Data akun pendaftar disimpan di browser pengguna melalui LocalStorage.
   - Tabel riwayat log data pendaftar aktif ditampilkan secara dinamis di bagian bawah halaman menggunakan manipulasi DOM.

---

## 🛠️ Bahasa Pemrograman & Teknologi yang Digunakan

Proyek website DittSign dibangun menggunakan kombinasi teknologi berikut:
* **HTML**: Menyusun struktur dasar kerangka layout dari setiap halaman website.
* **CSS**: Mengatur kustomisasi desain visual (desain sistem warna dasar gelap & emas, font keluarga Poppins dan Playfair Display, transisi animasi, dan kustomisasi override komponen Bootstrap).
* **JS (JavaScript)**: Menangani interaksi klien secara langsung (manipulasi DOM, penyimpanan data akun registrasi di LocalStorage, validasi form login, rendering baris tabel data pendaftar secara dinamis, dan efek scroll animasi).
* **PHP**: Menangani struktur modular halaman (menggabungkan file header dan footer secara berulang), menginisialisasi Session PHP (untuk status masuk login dan data item keranjang belanja), serta memproses rendering detail produk secara dinamis berdasarkan parameter GET.
* **Bootstrap**: Framework responsif berbasis CSS yang digunakan untuk mempercepat penataan layout grid responsive, kartu produk (cards), navigasi menu (navbar), menu dropdown, tombol, accordion metode pembayaran, tabs formulir, serta modal sukses pendaftaran.
* **Font Awesome**: Library ikon grafis eksternal yang diintegrasikan untuk mempercantik UI dengan berbagai ikon representatif.
* **LocalStorage Browser**: Penyimpanan sisi klien (client-side storage) sebagai database lokal untuk menampung data user hasil registrasi.
* **WhatsApp API**: Penghubung pemesanan langsung dari web ke nomor admin agensi dengan pesan pesanan terisi otomatis menggunakan teknik URL encoding.

---

## 📂 Struktur Folder dan File Project

Berikut adalah struktur direktori lengkap dari project website DittSign Studio:

```text
UjianHumma/
│
├── css/
│   └── style.css            # Custom CSS untuk pewarnaan tema gelap, emas, font, & layouting
│
├── images/
│   ├── about.png            # Gambar visual tentang kami
│   ├── backgroundheader.png  # Background hero banner utama
│   ├── logo.png             # Logo DittSign Studio
│   ├── QRIS.png             # Gambar kode QRIS pembayaran
│   ├── designlogo.jpg       # Gambar/thumbnail produk Desain Logo
│   ├── designcompany.jpg    # Gambar/thumbnail produk Desain Company Profile
│   ├── designstationery.jpg # Gambar/thumbnail produk Desain Stationery
│   ├── designbrosur.jpg     # Gambar/thumbnail produk Desain Brosur
│   ├── designbanner.png     # Gambar/thumbnail produk Desain Banner
│   ├── designwebsiteanduiux.jpg # Gambar/thumbnail produk Desain Website
│   ├── designfeedig.jpg     # Gambar/thumbnail produk Desain Feed Instagram
│   ├── portofoliokaryadesignpamflet.png # Aset karya portofolio 1
│   └── portofoliokaryadesignspmb.png     # Aset karya portofolio 2
│
├── includes/
│   ├── header.php           # Template pembuka HTML, metadata, Navigasi Navbar & Session PHP
│   └── footer.php           # Template penutup HTML, area informasi Footer, & Bootstrap Modals
│
├── js/
│   └── script.js            # Logika manipulasi DOM, validasi login, & database LocalStorage
│
├── cart.php                 # Halaman kelola keranjang belanja berbasis PHP Session
├── checkout.php             # Halaman rincian checkout, instruksi pembayaran, & integrasi WhatsApp
├── detail.php               # Halaman detail produk dinamis berdasarkan ID produk
├── index.php                # Halaman utama / landing page web agensi
├── login.php                # Halaman formulir login, register, dan tabel log pendaftar
├── logout.php               # Penghancur session aktif dan redirect kembali ke beranda
├── register.php             # File redirect otomatis menuju tab pendaftaran login.php
├── README.md                # Dokumentasi utama proyek website (File ini)
└── README2.md               # Panduan teks presentasi formal & cheat-sheet live coding ujian
```

---

## ⚙️ Penjelasan Hubungan Struktur & Alur Logika File

* **Konsep Modular (Layout PHP)**:
  Setiap file utama (`index.php`, `detail.php`, `login.php`, `cart.php`, `checkout.php`) memanggil file `includes/header.php` di baris pertama dan file `includes/footer.php` di baris terakhir menggunakan sintaks `include`. Ini memudahkan perawatan layout karena perubahan menu navigasi atau kontak footer cukup dilakukan di satu file template saja.
* **Logika Navbar Aktif**:
  Di dalam `includes/header.php`, sistem mendeteksi nama file yang sedang aktif menggunakan `basename($_SERVER['PHP_SELF'])` kemudian membubuhkan class `active` pada tautan menu navigasi yang sesuai.
* **Keranjang Belanja PHP Session**:
  Session PHP digunakan untuk menjaga data keranjang belanja dan status login tetap ada meskipun pengguna berpindah-pindah halaman, sebelum akhirnya dihancurkan saat logout dilakukan lewat `logout.php`.
* **Database Sisi Klien (Client-Side Database)**:
  Form registrasi pada `login.php` akan mengirim data input ke `js/script.js`. Fungsi di dalam JS akan menyimpan data tersebut ke dalam `localStorage` dengan kunci `'dittsign_users'`. Data ini kemudian dibaca kembali oleh fungsi `renderTable()` untuk dirender sebagai baris baru (`<tr>`) pada tabel HTML di halaman login tanpa memerlukan reload server database.
