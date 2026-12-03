<?php
// Bab 6 - Integrasi class Form + Database (database latihan_oop)
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

$pesan = "";
$tipe  = "sukses";
$error = [];
$data  = ["nama" => "", "email" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = [
        "nama"  => trim($_POST["nama"] ?? ""),
        "email" => trim($_POST["email"] ?? ""),
    ];
    if ($data["nama"] === "")                                  $error["nama"]  = "Nama wajib diisi.";
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL))    $error["email"] = "Email harus valid.";

    if (!$error) {
        try {
            $db = new Database("latihan_oop");
            $db->insert("users", $data);
            $pesan = "Data berhasil disimpan.";
            $data  = ["nama" => "", "email" => ""];
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $tipe  = "gagal";
            $pesan = ($ex->getCode() == 1062) ? "Email sudah terdaftar." : "Terjadi kesalahan saat menyimpan data.";
        }
    } else {
        $tipe  = "gagal";
        $pesan = "Nama wajib diisi dan email harus valid.";
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->setValues($data);
$form->setErrors($error);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Tambah Pengguna</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="wrap"><main class="wrap" style="margin-top:20px">
<h2>Form Input User (OOP)</h2>
<?php if ($pesan !== ""): ?><div class="alert alert-<?= e($tipe) ?>"><?= e($pesan) ?></div><?php endif; ?>
<div class="form-lebar"><?php $form->displayForm(); ?></div>
</main></div>
</body>
</html>
