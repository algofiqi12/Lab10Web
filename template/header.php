<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul ?? 'Halaman') ?> - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<header class="topbar">
    <div class="wrap">
        <a href="<?= url('home/index') ?>" class="logo"><?= e(APP_NAME) ?></a>
        <span class="sub">Praktikum 10 &mdash; PHP OOP &amp; Framework Modular</span>
        <?php if (sudahLogin()): ?>
            <form action="<?= url('auth/logout') ?>" method="post" class="logout">
                <?= csrfField() ?>
                <span>Halo, <?= e($_SESSION['user']['nama']) ?></span>
                <button type="submit">Logout</button>
            </form>
        <?php endif; ?>
    </div>
</header>
<div class="wrap layout">
<?php include __DIR__ . '/sidebar.php'; ?>
<main>
<?= tampilFlash() ?>
