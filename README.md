# Lab10Web - PHP OOP dan Framework Modular

| | |
|---|---|
| **Nama** | Muhammad Alghofiqi |
| **NIM** | 312310207 |
| **Prodi** | Teknik Informatika - Universitas Pelita Bangsa |
| **Mata Kuliah** | Pemrograman Web |
| **Praktikum** | 10 - PHP OOP dan Framework Modular |

## Deskripsi Project

Lanjutan CRUD pengguna dari [Lab9Web](https://github.com/algofiqi12/Lab9Web) yang disusun ulang secara OOP dan modular:

- **Class library** `Form` (membuat form dinamis) dan `Database` (MySQLi + prepared statement) di folder `class/`.
- **Front controller** `index.php` dengan routing berbasis whitelist, URL bersih `/modul/halaman` lewat `.htaccess`.
- **Modul** `home`, `about`, `user` (CRUD), dan `auth` (login/logout) di folder `module/`.
- **Template** header, sidebar, footer dipakai bersama di folder `template/`.
- Halaman latihan OOP (Mobil, Mahasiswa, Produk, Form, Database) di folder `latihan/`.

Keamanan yang diterapkan: prepared statement, escaping HTML, password di-hash (`password_hash`), token CSRF, hapus hanya lewat POST, route whitelist, dan folder internal diblokir dari browser.

## Kebutuhan Perangkat

- XAMPP / Laragon (Apache + MySQL/MariaDB), PHP 8.x dengan ekstensi `mysqli` dan `mbstring` (aktif bawaan XAMPP)
- Apache `mod_rewrite` aktif dan `AllowOverride All`
- Browser dan Visual Studio Code

## Instalasi

1. Salin folder `Lab10Web` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka phpMyAdmin lalu import:
   - `database.sql` (database `db_lab10web`, tabel `users`) untuk aplikasi utama
   - `latihan/latihan_oop.sql` (database `latihan_oop`) untuk Latihan 3 dan integrasi
4. Buka `http://localhost/Lab10Web/` lalu login dengan **admin@mail.com** / **admin123**.

### Mengaktifkan URL rewrite di XAMPP

1. Di `C:\xampp\apache\conf\httpd.conf` pastikan `LoadModule rewrite_module modules/mod_rewrite.so` tidak diberi `#`.
2. Pada blok `<Directory "C:/xampp/htdocs">` set `AllowOverride All`.
3. Restart Apache.
4. Jika nama folder bukan `Lab10Web`, ubah `RewriteBase` di `.htaccess`.

## Konfigurasi Database

Semua pengaturan koneksi ada di `config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "db_lab10web",
];
```

## Struktur Folder

```
Lab10Web/
├── .htaccess              URL rewrite + blokir folder internal
├── config.php             konfigurasi database
├── index.php              front controller + router (whitelist)
├── database.sql           skema + data awal aplikasi utama
├── class/
│   ├── Database.php       koneksi & operasi data (prepared statement)
│   └── Form.php           pembuat form dinamis
├── helpers/functions.php  escape, URL, flash message, CSRF, login
├── module/
│   ├── home/index.php
│   ├── about/index.php
│   ├── user/              index, tambah, ubah, hapus (+ form.php, validasi.php)
│   └── auth/              login, logout
├── template/              header, sidebar, footer, 404, 500
├── assets/css/style.css
├── latihan/               mobil, mahasiswa, produk, form_input, db_test, user_oop
└── screenshots/
```

## Daftar Route

URL berformat `/Lab10Web/<modul>/<halaman>`. Modul saja (`/user`) berarti halaman `index`.

| Route | File | Login | Keterangan |
|---|---|---|---|
| `home/index` (default `/`) | module/home/index.php | tidak | Ringkasan + pengguna terbaru |
| `about/index` | module/about/index.php | tidak | Info struktur aplikasi |
| `user/index` | module/user/index.php | ya | Daftar pengguna + pencarian (`?cari=`) |
| `user/tambah` | module/user/tambah.php | ya | Form tambah (Create) |
| `user/ubah?id=` | module/user/ubah.php | ya | Form ubah (Update) |
| `user/hapus` | module/user/hapus.php | ya | Hapus, hanya POST + CSRF (Delete) |
| `auth/login` | module/auth/login.php | tidak | Form login |
| `auth/logout` | module/auth/logout.php | - | Logout (POST) |
| selain di atas | template/404.php | - | Status HTTP 404 |

## Halaman Latihan

| URL | Materi |
|---|---|
| `/Lab10Web/latihan/mobil.php` | 2.2 class Mobil |
| `/Lab10Web/latihan/mahasiswa.php` | Latihan 1 |
| `/Lab10Web/latihan/form_input.php` | Bab 4 + Latihan 2 (semua tipe field, date, required, default, penerima POST) |
| `/Lab10Web/latihan/db_test.php` | Latihan 3 (koneksi, baca, insert, hapus, uji SQL injection) |
| `/Lab10Web/latihan/user_oop.php` | Bab 6 integrasi Form + Database |
| `/Lab10Web/latihan/produk.php` | Pengayaan A |

## Langkah Pengujian

1. `/Lab10Web/` menampilkan beranda; `/Lab10Web/about/index` menampilkan halaman tentang.
2. `/Lab10Web/user/index` sebelum login diarahkan ke halaman login.
3. Login salah menampilkan pesan gagal; login benar masuk ke daftar pengguna.
4. **Create**: tambah data kosong/email salah -> muncul pesan per field dan isian tidak hilang; tambah data valid -> muncul di daftar. Coba nama berisi tanda kutip dan `<script>`; tampil sebagai teks.
5. **Read**: daftar tampil, pencarian `?cari=rina` berfungsi.
6. **Update**: ubah nama tanpa mengisi password -> password lama tetap berlaku.
7. **Delete**: hapus lewat tombol (konfirmasi); membuka `/user/hapus` lewat URL ditolak; akun yang sedang login tidak bisa dihapus.
8. `/Lab10Web/admin/rahasia` dan `/Lab10Web/user/index/lain` menampilkan 404.
9. `/Lab10Web/config.php`, `/Lab10Web/class/Form.php`, `/Lab10Web/module/user/index.php` menghasilkan 403.

## Screenshot

### Bagian 1 - Class dan Object

**Kode class Mobil**

![Kode class Mobil](screenshots/01_mobil_kode.png)

**Hasil class Mobil (object independen)**

![Hasil class Mobil (object independen)](screenshots/02_mobil_hasil.png)

**Latihan 1 - class Mahasiswa**

![Latihan 1 - class Mahasiswa](screenshots/03_mahasiswa_hasil.png)

**Pengayaan A - class Produk**

![Pengayaan A - class Produk](screenshots/04_produk_hasil.png)

### Bagian 2 - Class Form

**Kode class/Form.php**

![Kode class/Form.php](screenshots/05_kode_form.png)

**Penggunaan Form (semua tipe field, default, required)**

![Penggunaan Form (semua tipe field, default, required)](screenshots/06_form_input.png)

**Hasil submit dengan escaping HTML (checkbox multi nilai)**

![Hasil submit dengan escaping HTML (checkbox multi nilai)](screenshots/07_form_hasil_submit.png)

### Bagian 3 - Class Database

**Kode class/Database.php dan config.php**

![Kode class/Database.php dan config.php](screenshots/08_kode_database.png)

**Koneksi + insert (input bertanda kutip) + uji SQL injection**

![Koneksi + insert (input bertanda kutip) + uji SQL injection](screenshots/09_database_insert.png)

**Operasi hapus**

![Operasi hapus](screenshots/10_database_hapus.png)

**Integrasi Form + Database**

![Integrasi Form + Database](screenshots/11_integrasi_form_database.png)

### Bagian 4 - Struktur, Template, Routing

**Struktur direktori**

![Struktur direktori](screenshots/12_struktur_direktori.png)

**Template header, sidebar, footer**

![Template header, sidebar, footer](screenshots/13_kode_template.png)

**Kode router index.php**

![Kode router index.php](screenshots/14_kode_router.png)

**Kode .htaccess**

![Kode .htaccess](screenshots/15_kode_htaccess.png)

**Route home/index**

![Route home/index](screenshots/16_beranda.png)

**Route about/index**

![Route about/index](screenshots/17_about.png)

**Route tidak terdaftar -> 404**

![Route tidak terdaftar -> 404](screenshots/18_routing_404.png)

**config.php tidak bisa dibuka langsung (403)**

![config.php tidak bisa dibuka langsung (403)](screenshots/19_config_diblok_403.png)

**File modul tidak bisa dibuka langsung (403)**

![File modul tidak bisa dibuka langsung (403)](screenshots/20_module_diblok_403.png)

### Bagian 5 - Pengujian CRUD

**Akses tanpa login diarahkan ke login**

![Akses tanpa login diarahkan ke login](screenshots/21_akses_tanpa_login.png)

**Login gagal**

![Login gagal](screenshots/22_login_gagal.png)

**Login berhasil + Read (daftar pengguna)**

![Login berhasil + Read (daftar pengguna)](screenshots/23_login_berhasil_daftar_user.png)

**Create - form tambah**

![Create - form tambah](screenshots/24_form_tambah.png)

**Create - validasi server-side gagal (isian tidak hilang)**

![Create - validasi server-side gagal (isian tidak hilang)](screenshots/25_tambah_validasi_gagal.png)

**Create - berhasil (nama bertanda kutip)**

![Create - berhasil (nama bertanda kutip)](screenshots/26_tambah_berhasil.png)

**Pencarian**

![Pencarian](screenshots/27_pencarian.png)

**Update - form ubah**

![Update - form ubah](screenshots/28_form_ubah.png)

**Update - berhasil**

![Update - berhasil](screenshots/29_ubah_berhasil.png)

**Delete - berhasil**

![Delete - berhasil](screenshots/30_hapus_berhasil.png)

**Delete - akun sendiri ditolak**

![Delete - akun sendiri ditolak](screenshots/31_hapus_akun_sendiri_ditolak.png)

**Delete - akses lewat URL (GET) ditolak**

![Delete - akses lewat URL (GET) ditolak](screenshots/32_hapus_via_url_ditolak.png)

**Ubah dengan ID tidak ada**

![Ubah dengan ID tidak ada](screenshots/33_ubah_id_tidak_ada.png)

**Logout**

![Logout](screenshots/34_logout.png)

## Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Dengan aturan rewrite dasar, URL `index.php/user/index` ikut ditulis ulang menjadi `index.php/index.php/user/index`. | Ditambah aturan `RewriteRule ^index\.php - [L]` sebelum aturan utama. |
| `PATH_INFO` bisa kosong pada konfigurasi server tertentu. | Router memakai `PATH_INFO`, dan jika kosong membaca path dari `REQUEST_URI` setelah dikurangi `BASE_URL`. |
| Contoh `Database` pada modul menggabungkan input ke string SQL (rawan SQL injection). | Semua query memakai prepared statement; nama tabel/kolom divalidasi dengan pola `[A-Za-z0-9_]`. |
| Redirect setelah simpan memunculkan `headers already sent` karena header sudah tercetak. | Modul dijalankan dulu dengan `ob_start()`, baru template header dan footer dicetak. |
| `mb_strlen()` tidak ditemukan pada PHP tanpa ekstensi `mbstring`. | Aktifkan `extension=mbstring` di `php.ini` (sudah aktif di XAMPP). |

> Catatan: sesuaikan tabel ini dengan kendala yang benar-benar kamu alami saat praktikum.

## Jawaban Pertanyaan Pemahaman

1. **Class** adalah cetak biru yang mendefinisikan property dan method, **object** adalah wujud (instance) dari class tersebut. Contoh: `Mobil` adalah class, `$mobilA = new Mobil()` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object dengan data berbeda.
2. **Constructor** (`__construct()`) mengisi nilai awal object. Method ini otomatis dijalankan saat object dibuat dengan `new`.
3. **public**: bisa diakses dari mana saja. **private**: hanya dari class yang mendeklarasikannya. **protected**: dari class itu dan class turunannya.
4. `$this` merujuk ke object yang sedang menjalankan method, misalnya `$this->warna` berarti property `warna` milik object itu.
5. File class hanya berisi deklarasi (definisi) class. Class baru bekerja setelah file dimuat dengan `require_once` dan dibuat object-nya, sehingga file bisa dipakai ulang di banyak halaman tanpa mencetak apa pun.
6. Muat `Form.php` -> `new Form($action, $submit)` -> panggil `addField()` untuk tiap field (opsional `setValues()`, `setErrors()`) -> panggil `displayForm()` untuk mencetak HTML form.
7. Class `Database` bertanggung jawab atas koneksi dan operasi data (baca, tambah, ubah, hapus) agar halaman tidak menulis kode koneksi/SQL sendiri.
8. Agar mengganti server, user, atau password cukup di satu file (`config.php`) tanpa menyentuh class, dan kredensial mudah dijaga agar tidak ikut ter-upload.
9. **Module** berisi fitur/halaman (isi konten per modul), sedangkan **template** berisi layout bersama (header, sidebar, footer) yang membungkus konten semua modul.
10. `index.php` adalah pintu masuk tunggal: membaca URL, memeriksa route pada whitelist dan hak akses, memuat class library, lalu menyusun template dan modul menjadi satu respons.
11. Aturan di `.htaccess` memeriksa apakah URL yang diminta adalah file/folder asli (`!-f`, `!-d`). Jika bukan, permintaan diteruskan ke `index.php/<path>` sehingga path terbaca di `PATH_INFO`.
12. Agar hanya file yang memang direncanakan yang bisa dimuat. Tanpa whitelist, path file yang dibentuk dari input URL bisa disalahgunakan (misalnya `../config`) untuk membuka file lain.
13. **SQL injection** terjadi ketika input pengguna digabung ke string SQL sehingga bisa mengubah makna query (contoh `' OR '1'='1`). **Prepared statement** memisahkan struktur SQL dari data: query dikirim dulu dengan tanda `?`, nilai dikirim terpisah dan selalu diperlakukan sebagai data, bukan perintah SQL.
14. Browser mengirim request -> Apache menerapkan rewrite di `.htaccess` -> `index.php` membaca path dan mencocokkan route whitelist -> memuat class library -> `template/header.php` dicetak -> modul dijalankan (memakai `Form` dan `Database`) -> `template/footer.php` dicetak -> respons HTML dikirim ke browser.
