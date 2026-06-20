# 📄 PANDUAN PRESENTASI & CHEAT-SHEET MODIFIKASI KODE (KELAS INDUSTRI)

_File ini dibuat khusus sebagai panduan teks presentasi formal dan petunjuk modifikasi kode langsung (Live Coding)._

---

## 🎤 BAGIAN 1: TEKS PRESENTASI FORMAL (BAHASA SOPAN)

_Gunakan teks di bawah ini sebagai naskah saat mempresentasikan aplikasi Anda di hadapan Bapak/Ibu Penguji & Pembimbing Industri._

### 1. Pembuka (Greeting & Perkenalan)

> "Assalamu’alaikum Warahmatullahi Wabarakatuh. Selamat pagi/siang kepada Bapak/Ibu Penguji dan Bapak/Ibu Pembimbing Industri yang saya hormati.
>
> Perkenalkan, nama saya **[Nama Anda]** dari kelas **[Kelas Anda]**. Pada kesempatan yang berharga ini, saya akan mempresentasikan hasil proyek ujian praktek saya yang berjudul **'Website Landing Page Multipage Agensi Jasa Desain Digital DittSign berbasis UMKM'**.
>
> Proyek ini dirancang menggunakan arsitektur modular PHP, integrasi framework Bootstrap untuk antarmuka yang responsif, serta logika JavaScript DOM tanpa database yang memanfaatkan LocalStorage browser."

---

### 2. Penjelasan Konsep & Latar Belakang Desain

> "Bapak/Ibu Penguji yang saya hormati, proyek ini mengambil tema **UMKM** dengan tujuan membantu para pelaku usaha mikro, kecil, dan menengah untuk menaikkan nilai estetika brand mereka.
>
> Secara visual, website ini menggunakan pendekatan **Premium Dark Theme** dengan perpaduan warna **Emas (Gold)** sebagai aksen utama. Pemilihan warna emas ini menyimbolkan kualitas premium dan eksklusivitas, sedangkan latar belakang gelap memberikan kesan modern, bersih, dan profesional.
>
> Tata letak halaman dirancang sepenuhnya responsif menggunakan sistem grid Bootstrap agar tetap nyaman diakses baik melalui komputer desktop, tablet, maupun telepon genggam."

---

### 3. Alur Demo Aplikasi (Skenario Demonstrasi)

#### **Langkah 1: Menunjukkan Halaman Utama (Beranda)**

> "Pertama, mari kita perhatikan halaman **Beranda (index.php)**. Di halaman utama ini, terdapat 7 komponen penilaian wajib:
>
> 1. **Hero Section** dengan visual banner yang menarik.
> 2. **Subheadline** sebagai tagline utama.
> 3. **Item Produk** yang menampilkan 7 kategori jasa desain kami menggunakan Bootstrap Cards.
> 4. **Media Visual (Portofolio)** yang memajang karya desain terbaik.
> 5. **Alur Pemesanan** yang interaktif.
> 6. **Testimoni Pelanggan** dengan inisial avatar.
> 7. **Footer** di bagian bawah yang memuat kontak, sosial media resmi, dan hak cipta tahun 2026."

#### **Langkah 2: Menunjukkan Detail Dinamis (detail.php)**

> "Jika kita mengklik salah satu tombol 'Detail & Order' pada layanan kami—misalnya **Desain Logo**—maka sistem akan mengarahkan kita ke halaman **detail.php?id=1**.
>
> Halaman ini bersifat dinamis. PHP mendeteksi parameter ID pada URL, kemudian mencocokkannya dengan index array data produk untuk menampilkan deskripsi lengkap, rincian fitur checklist, harga, dan waktu pengerjaan secara otomatis tanpa perlu membuat file HTML terpisah untuk tiap layanan."

#### **Langkah 3: Menunjukkan Sistem Keranjang Belanja & Form WhatsApp**

> "Ketika user telah login, mereka dapat menambahkan beberapa layanan sekaligus ke dalam keranjang belanja **(cart.php)** dan melakukan checkout secara bersamaan di halaman **checkout.php**.
>
> Pada halaman checkout, total harga dihitung secara otomatis oleh sistem. Di sini juga ditampilkan instruksi pembayaran via QRIS dan bank transfer. Saat tombol pemesanan ditekan, sistem akan memicu tautan WhatsApp dengan pesan detail pesanan yang terisi otomatis (_auto-text_) menggunakan metode URL encoding."

#### **Langkah 4: Menunjukkan Form Register, Login, & DOM Table**

> "Terakhir, pada halaman **login.php**, terdapat formulir masuk dan pendaftaran. Mari kita simulasikan proses registrasi.
>
> Ketika saya mengisi Form Registrasi dan menekan tombol 'Daftar', JavaScript DOM akan menangkap input data tersebut, menyimpannya ke dalam **LocalStorage browser**, menampilkan modal informasi sukses registrasi, dan merender data baru tersebut ke dalam tabel pendaftar di bagian bawah halaman secara instan tanpa reload database.
>
> Demi alasan keamanan data (_data integrity_), tabel pendaftar ini sengaja dirancang bersih tanpa tombol hapus agar tidak dimanipulasi oleh pihak yang tidak berwenang."

---

### 4. Penutup Presentasi

> "Demikian demonstrasi alur sistem dari website DittSign yang dapat saya sampaikan. Selanjutnya, saya siap untuk menerima masukan, pertanyaan, maupun tantangan modifikasi kode dari Bapak/Ibu Penguji. Terima kasih atas perhatiannya.
>
> Wassalamu’alaikum Warahmatullahi Wabarakatuh."

---

## 🛠️ BAGIAN 2: PANDUAN TEKNIS PENJELASAN KODE (BEDAH KODE)

_Gunakan panduan ini jika penguji meminta Anda membuka teks editor (VS Code) dan menjelaskan fungsi baris kode tertentu._

### 1. Menjelaskan Modular Layout (PHP Include)

- **Pertanyaan Penguji**: _"Tunjukkan di mana Anda menggabungkan file Header dan Footer!"_
- **Lokasi Kode**: Bagian paling atas dan paling bawah pada semua file halaman PHP utama (misal: `index.php`).
- **Cara Menjelaskan**:

  ```php
  // Baris paling atas:
  include 'includes/header.php';

  // Baris paling bawah:
  include 'includes/footer.php';
  ```

  > "Saya menggunakan sintaks PHP `include` untuk memecah struktur layout agar modular. File `header.php` menangani bagian pembuka dokumen HTML dan navigasi, sedangkan `footer.php` menangani bagian penutup dan script. Dengan metode ini, pemeliharaan kode menjadi jauh lebih efisien karena kita hanya perlu mengedit satu file template untuk mengubah tampilan navigasi di semua halaman."

### 2. Menjelaskan Logika Penangkapan Parameter URL (detail.php)

- **Pertanyaan Penguji**: _"Bagaimana cara data detail produk berubah secara otomatis saat di-klik?"_
- **Lokasi Kode**: [detail.php](file:///c:/laragon/www/UjianHumma/detail.php) (Baris 16-20 & Baris 145-150).
- **Cara Menjelaskan**:
  ```php
  $id = isset($_GET['id']) ? intval($_GET['id']) : 1;
  $item = $produk[$id];
  ```
  > "Sistem menggunakan metode **HTTP GET**. Ketika user mengakses tautan dengan parameter (misal: `detail.php?id=3`), PHP menangkap nilai ID tersebut melalui array superglobal `$_GET['id']`. Nilai tersebut dicasting menjadi integer demi keamanan, kemudian digunakan sebagai index untuk mengambil data spesifik di dalam array asosiatif `$produk` yang menampung data ke-7 layanan kami."

### 3. Menjelaskan Logika DOM & LocalStorage (js/script.js)

- **Pertanyaan Penguji**: _"Di mana proses penyimpanan data registrasi Anda berlangsung?"_
- **Lokasi Kode**: [script.js](file:///c:/laragon/www/UjianHumma/js/script.js) (Fungsi `tambahData()` dan `renderTable()`).
- **Cara Menjelaskan**:
  > "Proses pendaftaran menggunakan logika manipulasi DOM dan Web Storage. Di fungsi `tambahData()`, kami menangkap nilai input dari field form register. Data tersebut dimasukkan ke dalam array objek, diconvert menjadi teks JSON via `JSON.stringify()`, lalu disimpan di browser menggunakan `localStorage.setItem('dittsign_users', ...)`.
  >
  > Setelah data tersimpan, fungsi `renderTable()` dipanggil. Fungsi ini bertugas membersihkan tabel terlebih dahulu, membaca data dari LocalStorage, lalu menggunakan metode `document.createElement('tr')` untuk menambahkan baris HTML baru berisi nama, email, dan username pendaftar ke dalam tabel secara dinamis."

### 4. Menjelaskan Logika Login Statis

- **Pertanyaan Penguji**: _"Tunjukkan di mana logika pencocokan akun masuk/login!"_
- **Lokasi Kode**: [script.js](file:///c:/laragon/www/UjianHumma/js/script.js) (Fungsi `prosesLogin()`).
- **Cara Menjelaskan**:
  > "Logika login dilakukan secara client-side di dalam fungsi `prosesLogin()`. Pertama, sistem melakukan pencocokan dengan kredensial statis (hardcoded) untuk peran administrator, yaitu username `admin` dan password `12345`.
  >
  > Jika input tidak cocok dengan admin, sistem akan membaca data array pendaftar di LocalStorage dan mencari apakah ada username dan password yang cocok menggunakan metode JavaScript `users.find()`. Jika ditemukan cocok, status session login diaktifkan dan user diarahkan masuk."

---

## 💻 BAGIAN 3: PANDUAN MODIFIKASI KODE LANGSUNG (LIVE CODING)

_Gunakan bagian ini sebagai contekan cepat jika penguji meminta Anda mengubah fungsi atau tampilan kode secara langsung saat ujian._

### 🛠️ Modifikasi 1: Mengubah Warna Utama Website secara Instan

- **Instruksi Penguji**: _"Ubah warna emas website ini menjadi warna Biru Laut / Hijau!"_
- **File Target**: [style.css](file:///c:/laragon/www/UjianHumma/css/style.css) (Baris 14-18)
- **Langkah Eksekusi**:
  Cari baris selector `:root` di bagian paling atas file CSS:
  ```css
  :root {
    --primary: #d4af37; /* Ganti kode warna emas ini */
    --secondary: #aa7c11; /* Ganti kode warna emas gelap ini */
    --dark: #1e1e24;
  }
  ```

  - **Untuk Warna Biru**: Ganti `--primary` menjadi `#0077b6` dan `--secondary` menjadi `#0096c7`.
  - **Untuk Warna Hijau**: Ganti `--primary` menjadi `#2ed573` dan `--secondary` menjadi `#26af5f`.
    > _Catatan: Karena website ini menggunakan CSS Variables, cukup mengubah dua baris kode di atas maka tombol, link menu aktif, border, ikon, dan seluruh aksen visual di seluruh website akan ikut berubah secara otomatis!_

---

### 🛠️ Modifikasi 2: Mengubah Harga & Nama Layanan

- **Instruksi Penguji**: _"Ubah harga Desain Logo dari Rp 150.000 menjadi Rp 300.000 dan ubah namanya!"_
- **File Target**: Anda harus mengubahnya di 4 file agar datanya sinkron:
  1.  [index.php](file:///c:/laragon/www/UjianHumma/index.php) (Cari tag harga layanan pertama di HTML)
  2.  [detail.php](file:///c:/laragon/www/UjianHumma/detail.php) (Cari index `1` di dalam array `$produk`)
  3.  [cart.php](file:///c:/laragon/www/UjianHumma/cart.php) (Cari index `1` di dalam array `$produk`)
  4.  [checkout.php](file:///c:/laragon/www/UjianHumma/checkout.php) (Cari index `1` di dalam array `$produk`)
- **Langkah Eksekusi (Contoh di detail.php/cart.php/checkout.php)**:
  ```diff
  - 'harga'     => 'Rp 150.000',
  - 'harga_raw' => 150000,
  + 'harga'     => 'Rp 300.000',
  + 'harga_raw' => 300000,
  ```

---

### 🛠️ Modifikasi 3: Mengubah Akun Login Default

- **Instruksi Penguji**: _"Ganti password admin statis dari 12345 menjadi admin123!"_
- **File Target**: [script.js](file:///c:/laragon/www/UjianHumma/js/script.js) (Baris 144-145)
- **Langkah Eksekusi**:
  Cari fungsi `prosesLogin()`, lalu ubah isi variabel berikut:
  ```javascript
  var adminUsername = "admin";
  var adminPassword = "admin123"; // Ubah dari '12345' menjadi 'admin123'
  ```

---

### 🛠️ Modifikasi 4: Mengubah Jumlah Kolom Grid Bootstrap

- **Instruksi Penguji**: _"Tampilkan layanan jasa menjadi 2 kolom atau 4 kolom sejajar di layar laptop!"_
- **File Target**: [index.php](file:///c:/laragon/www/UjianHumma/index.php) (Cari class pembungkus kolom layanan di baris 126, 144, 162, 180, 198, 216, 234)
- **Langkah Eksekusi**:
  - **Untuk Tampilan 2 Kolom Sejajar**: Ganti class pembungkus kolom `col-lg-4` menjadi `col-lg-6` pada ketujuh div layanan tersebut.
  - **Untuk Tampilan 4 Kolom Sejajar**: Ganti class pembungkus kolom `col-lg-4` menjadi `col-lg-3` pada ketujuh div layanan tersebut.

---

### 🛠️ Modifikasi 5: Menambahkan Kolom Input Baru pada Form Registrasi (Tingkat Lanjut)

- **Instruksi Penguji**: _"Tambahkan kolom input 'Nomor HP' pada Form Register dan tampilkan nomor tersebut di tabel pendaftar!"_
- **Langkah Eksekusi**:
  1.  **Buka file [login.php](file:///c:/laragon/www/UjianHumma/login.php)**, cari form registrasi (sekitar baris 190) dan tambahkan kolom input baru sebelum tombol submit:
      ```html
      <div class="form-floating mb-3">
        <input
          type="text"
          class="form-control"
          id="nohp"
          placeholder="Nomor Handphone"
          required
        />
        <label for="nohp">Nomor Handphone</label>
      </div>
      ```
  2.  Masih di file **[login.php](file:///c:/laragon/www/UjianHumma/login.php)**, cari tag header tabel (`<thead>` sekitar baris 225) dan tambahkan kolom baru:
      ```html
      <th>Username</th>
      <th>No HP</th>
      <!-- Kolom Baru -->
      ```
  3.  **Buka file [script.js](file:///c:/laragon/www/UjianHumma/js/script.js)**, cari fungsi `tambahData()` (sekitar baris 77), tangkap input No HP tersebut:
      ```javascript
      var nohp = document.getElementById("nohp").value.trim();
      // Tambahkan ke validasi wajib diisi jika perlu
      ```
      Lalu simpan ke dalam push objek data:
      ```javascript
      users.push({
        nama: nama,
        email: email,
        username: username,
        password: password,
        nohp: nohp, // Simpan No HP
      });
      ```
  4.  Di dalam fungsi `renderTable()` (sekitar baris 58), tambahkan data No HP ke dalam cetak baris HTML:
      ```javascript
      barisBaru.innerHTML =
        "<td>" +
        (index + 1) +
        "</td>" +
        "<td>" +
        escapeHTML(user.nama) +
        "</td>" +
        "<td>" +
        escapeHTML(user.email) +
        "</td>" +
        "<td>" +
        escapeHTML(user.username) +
        "</td>" +
        "<td>" +
        escapeHTML(user.nohp) +
        "</td>"; // Tampilkan No HP
      ```
