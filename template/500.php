<?php $judul = 'Kesalahan'; ?>
<section class="hal-404">
    <h2>Terjadi kesalahan</h2>
    <p><?= e($pesanError ?? 'Permintaan tidak dapat diproses.') ?></p>
    <a href="<?= url('home/index') ?>" class="btn">Kembali ke beranda</a>
</section>
