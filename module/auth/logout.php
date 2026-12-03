<?php
// module/auth/logout.php - hanya lewat POST + CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && cekCsrf()) {
    unset($_SESSION['user']);
    session_regenerate_id(true);
    setFlash('sukses', 'Kamu sudah logout.');
}
redirect('auth/login');
