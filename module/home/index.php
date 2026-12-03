<?php
// module/home/index.php
$judul = 'Beranda';

$totalUser = $db->count('users');
$terbaru   = $db->fetchAll("SELECT nama, email, alamat FROM users ORDER BY id DESC LIMIT 3");
?>
<h2>Beranda</h2>
<p>Aplikasi CRUD pengguna versi <b>OOP &amp; modular</b>. Semua halaman dimuat lewat
   <code>index.php</code> (front controller) dengan URL <code>/modul/halaman</code>.</p>

<div class="kotak-info">
    <div><span class="angka"><?= $totalUser ?></span><span>pengguna terdaftar</span></div>
    <div><span class="angka"><?= count($routes) ?></span><span>route terdaftar</span></div>
</div>

<h3>Pengguna terbaru</h3>
<table class="tabel">
    <tr><th>Nama</th><th>Email</th><th>Alamat</th></tr>
    <?php foreach ($terbaru as $u): ?>
    <tr>
        <td><?= e($u['nama']) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><?= e(ringkasTeks($u['alamat'] ?? '', 30)) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
