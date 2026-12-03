<nav class="sidebar">
    <a href="<?= url('home/index') ?>" class="<?= menuAktif('home') ?>">Beranda</a>
    <a href="<?= url('user/index') ?>" class="<?= menuAktif('user') ?>">Data Pengguna</a>
    <a href="<?= url('user/tambah') ?>" class="sub-link <?= ($module === 'user' && $page === 'tambah') ? 'aktif' : '' ?>">+ Tambah Pengguna</a>
    <a href="<?= url('about/index') ?>" class="<?= menuAktif('about') ?>">Tentang</a>
    <?php if (!sudahLogin()): ?>
        <a href="<?= url('auth/login') ?>" class="<?= menuAktif('auth') ?>">Login</a>
    <?php endif; ?>
</nav>
