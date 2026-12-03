<?php
// module/user/tambah.php (Create)
require_once __DIR__ . '/validasi.php';
require_once __DIR__ . '/form.php';
$judul = 'Tambah Pengguna';

$data  = ['nama' => '', 'email' => '', 'password' => '', 'alamat' => ''];
$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!cekCsrf()) {
        setFlash('gagal', 'Token tidak valid, silakan ulangi.');
        redirect('user/tambah');
    }

    $data = [
        'nama'     => trim($_POST['nama'] ?? ''),
        'email'    => trim($_POST['email'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'alamat'   => trim($_POST['alamat'] ?? ''),
    ];
    $error = validasiUser($data, $db);

    if (!$error) {
        $db->insert('users', [
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'alamat'   => $data['alamat'],
        ]);
        setFlash('sukses', 'Pengguna "' . $data['nama'] . '" berhasil ditambahkan.');
        redirect('user/index');
    }
}
$form = buatFormUser($data, $error, false);
?>
<h2>Tambah Pengguna</h2>
<?php if ($error): ?><div class="alert alert-gagal">Data belum valid, periksa kembali isian form.</div><?php endif; ?>
<?php $form->displayForm(); ?>
