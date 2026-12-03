<?php
// module/about/index.php
$judul = 'Tentang';
?>
<h2>Tentang Aplikasi</h2>
<p>Aplikasi ini adalah pengembangan CRUD Praktikum 9 menjadi struktur OOP dan modular.</p>

<table class="tabel">
    <tr><th>Bagian</th><th>Tanggung jawab</th></tr>
    <tr><td><code>index.php</code></td><td>Front controller dan router (whitelist route)</td></tr>
    <tr><td><code>config.php</code></td><td>Konfigurasi koneksi database</td></tr>
    <tr><td><code>class/</code></td><td>Class library: <code>Form</code> dan <code>Database</code></td></tr>
    <tr><td><code>module/</code></td><td>Fitur per modul: home, about, user, auth</td></tr>
    <tr><td><code>template/</code></td><td>Header, sidebar, footer, halaman 404/500</td></tr>
    <tr><td><code>helpers/</code></td><td>Function umum (escape, URL, flash, CSRF)</td></tr>
    <tr><td><code>.htaccess</code></td><td>URL rewrite ke <code>index.php</code></td></tr>
</table>
