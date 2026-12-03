<?php
// Latihan 1 - Class dan Object: class Mahasiswa
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }
}

$m1 = new Mahasiswa("312310207", "Muhammad Alghofiqi", "Teknik Informatika");
$m2 = new Mahasiswa("312310001", "Rina Marlina", "Sistem Informasi");
$m3 = new Mahasiswa("312310002", "Dimas Prasetyo", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Mahasiswa</title></head>
<body>
<h2>Latihan 1 - Class Mahasiswa</h2>

<h3>Kondisi awal</h3>
<p><?php $m1->tampilkanData(); ?></p>
<p><?php $m2->tampilkanData(); ?></p>
<p><?php $m3->tampilkanData(); ?></p>

<?php $m2->ubahProgramStudi("Teknik Informatika"); ?>
<h3>Setelah mahasiswa 2 pindah prodi (mahasiswa 1 &amp; 3 tidak berubah)</h3>
<p><?php $m1->tampilkanData(); ?></p>
<p><?php $m2->tampilkanData(); ?></p>
<p><?php $m3->tampilkanData(); ?></p>
</body>
</html>
