<?php
// Pengayaan A - class Produk (property private, perubahan lewat method)
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = max(0, (int) $harga);
        $this->stok  = max(0, (int) $stok);
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru < 0) return false;   // harga tidak boleh negatif
        $this->harga = (int) $hargaBaru;
        return true;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah <= 0) return false;     // hanya jumlah positif
        $this->stok += (int) $jumlah;
        return true;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
    }
}

$p = new Produk("P001", "Keyboard Mekanik", 450000, 10);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pengayaan A - Produk</title></head>
<body>
<h2>Pengayaan A - Class Produk</h2>
<h3>Awal</h3>
<p><?php $p->tampilkanInfo(); ?></p>
<?php $p->ubahHarga(425000); $p->tambahStok(5); ?>
<h3>Setelah ubahHarga(425000) dan tambahStok(5)</h3>
<p><?php $p->tampilkanInfo(); ?></p>
<?php $ok = $p->tambahStok(-3); ?>
<p>tambahStok(-3) ditolak: <b><?= $ok ? 'tidak' : 'ya' ?></b></p>
<?php // echo $p->harga;  // Fatal error: property private tidak bisa diakses dari luar ?>
</body>
</html>
