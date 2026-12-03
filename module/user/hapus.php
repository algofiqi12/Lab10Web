<?php
// module/user/hapus.php (Delete) - hanya lewat POST + CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !cekCsrf()) {
    setFlash('gagal', 'Permintaan hapus tidak valid.');
    redirect('user/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    setFlash('gagal', 'ID pengguna tidak valid.');
} elseif ($id === $_SESSION['user']['id']) {
    setFlash('gagal', 'Akun yang sedang login tidak bisa dihapus.');
} elseif ($db->delete('users', ['id' => $id]) > 0) {
    setFlash('sukses', 'Pengguna berhasil dihapus.');
} else {
    setFlash('gagal', 'Pengguna tidak ditemukan.');
}
redirect('user/index');
