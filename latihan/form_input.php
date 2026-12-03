<?php
// Bab 4 + Latihan 2 - penggunaan class Form dan penerima POST
require_once __DIR__ . '/../class/Form.php';

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "placeholder" => "Nama sesuai KTP"]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true, "max" => date("Y-m-d")]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha",
], ["value" => "Islam"]);                                   // nilai default select
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling",
], ["value" => ["Coding"]]);                                // default checkbox
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["rows" => 4, "value" => "Cikarang, Kabupaten Bekasi"]);

$hasil = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasil = $_POST;
    unset($hasil["pass"]);                  // password tidak ditampilkan kembali
    $form->setValues($_POST);               // isian tidak hilang setelah submit
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Form Mahasiswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="wrap"><main class="wrap" style="margin-top:20px">
<h2>Form Input Mahasiswa</h2>

<?php if ($hasil !== null): ?>
<div class="kotak-hasil">
    <b>Data yang diterima (di-escape dengan htmlspecialchars):</b>
    <table class="tabel">
    <?php foreach ($hasil as $k => $v): ?>
        <tr>
            <th><?= e($k) ?></th>
            <td><?= is_array($v) ? e(implode(", ", $v)) : e($v) ?></td>
        </tr>
    <?php endforeach; ?>
    </table>
</div>
<?php endif; ?>

<div class="form-lebar"><?php $form->displayForm(); ?></div>
</main></div>
</body>
</html>
