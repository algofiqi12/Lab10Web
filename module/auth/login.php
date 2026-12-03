<?php
// module/auth/login.php
$judul = 'Login';

if (sudahLogin()) {
    redirect('user/index');
}

$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!cekCsrf()) {
        setFlash('gagal', 'Token tidak valid, silakan ulangi.');
        redirect('auth/login');
    }

    $user = $db->fetchOne("SELECT id, nama, password FROM users WHERE email = ?", [$email]);

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $user['id'], 'nama' => $user['nama']];
        setFlash('sukses', 'Login berhasil. Selamat datang, ' . $user['nama'] . '!');
        redirect('user/index');
    }
    setFlash('gagal', 'Email atau password salah.');
    redirect('auth/login');
}

$form = new Form(url('auth/login'), 'Masuk');
$form->addHidden('csrf', csrfToken());
$form->addField('email', 'Email', 'email', [], ['required' => true]);
$form->addField('password', 'Password', 'password', [], ['required' => true]);
$form->setValues(['email' => $email]);
?>
<div class="kotak-login">
    <h2>Login</h2>
    <p class="ket">Halaman Data Pengguna hanya bisa dibuka setelah login.</p>
    <?php $form->displayForm(); ?>
    <p class="ket">Akun demo: <code>admin@mail.com</code> / <code>admin123</code></p>
</div>
