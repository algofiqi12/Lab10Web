<?php
// Latihan 3 - uji class Database: koneksi, baca, insert, delete (semua prepared statement)
require_once __DIR__ . '/../class/Database.php';

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

$pesan = [];
try {
    $db = new Database("latihan_oop");          // database khusus latihan
    $pesan[] = "Koneksi database berhasil.";

    // insert dengan input berisi tanda kutip: aman karena prepared statement
    if (isset($_GET["isi"])) {
        $contoh = [
            ["Budi O'Connor", "budi" . time() . "@mail.com"],
            ['Siti "Sit" Aminah', "siti" . time() . "@mail.com"],
        ];
        foreach ($contoh as [$nama, $email]) {
            $id = $db->insert("users", ["nama" => $nama, "email" => $email]);
            $pesan[] = "Insert berhasil, id = $id.";
        }
    }

    // delete
    if (isset($_GET["hapus"])) {
        $id = filter_var($_GET["hapus"], FILTER_VALIDATE_INT);
        $n  = $id ? $db->delete("users", ["id" => $id]) : 0;
        $pesan[] = $n > 0 ? "Data id $id berhasil dihapus." : "Data tidak ditemukan / id tidak valid.";
    }

    // percobaan SQL injection: dianggap teks biasa, bukan perintah SQL
    $cari  = "' OR '1'='1";
    $hasil = $db->fetchAll("SELECT id, nama, email FROM users WHERE nama = ?", [$cari]);
    $pesan[] = "Uji injeksi dengan input \"" . $cari . "\" menghasilkan " . count($hasil) . " baris (aman).";

    $users = $db->fetchAll("SELECT id, nama, email FROM users ORDER BY id");
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan[] = ($ex instanceof RuntimeException) ? $ex->getMessage() : "Operasi gagal: " . ($ex->getCode() == 1062 ? "email sudah terdaftar." : "terjadi kesalahan.");
    $users = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Latihan 3 - Database</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="wrap"><main class="wrap" style="margin-top:20px">
<h2>Latihan 3 - Class Database</h2>
<?php foreach ($pesan as $p): ?><div class="alert alert-sukses"><?= e($p) ?></div><?php endforeach; ?>

<p><a class="btn" href="?isi=1">Insert 2 data contoh (ada tanda kutip)</a></p>

<table class="tabel">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php if (!$users): ?><tr><td colspan="4" class="kosong">Belum ada data.</td></tr><?php endif; ?>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u["id"] ?></td><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td>
        <td><a class="btn btn-kecil btn-hapus" href="?hapus=<?= (int) $u["id"] ?>">Hapus</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</main></div>
</body>
</html>
