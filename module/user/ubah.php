<?php
// module/user/ubah.php (Update)
require_once __DIR__ . '/validasi.php';
require_once __DIR__ . '/form.php';
$judul = 'Ubah Pengguna';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('gagal', 'ID pengguna tidak valid.');
    redirect('user/index');
}

$user = $db->fetchOne("SELECT * FROM users WHERE id = ?", [$id]);
if (!$user) {
    setFlash('gagal', 'Pengguna tidak ditemukan.');
    redirect('user/index');
}

$data  = ['nama' => $user['nama'], 'email' => $user['email'], 'password' => '', 'alamat' => $user['alamat'] ?? ''];
$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!cekCsrf()) {
        setFlash('gagal', 'Token tidak valid, silakan ulangi.');
        redirect('user/ubah', ['id' => $id]);
    }

    $data = [
        'nama'     => trim($_POST['nama'] ?? ''),
        'email'    => trim($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'alamat'   => trim($_POST['alamat'] ?? ''),
    ];
    $error = validasiUser($data, $db, $id, false);

    if (!$error) {
        $set = ['nama' => $data['nama'], 'email' => $data['email'], 'alamat' => $data['alamat']];
        if ($data['password'] !== '') {
            $set['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $db->update('users', $set, ['id' => $id]);

        if ($_SESSION['user']['id'] === $id) {
            $_SESSION['user']['nama'] = $data['nama'];
        }
        setFlash('sukses', 'Data pengguna berhasil diperbarui.');
        redirect('user/index');
    }
}
$form = buatFormUser($data, $error, true);
?>
<h2>Ubah Pengguna</h2>
<?php if ($error): ?><div class="alert alert-gagal">Data belum valid, periksa kembali isian form.</div><?php endif; ?>
<?php $form->displayForm(); ?>
