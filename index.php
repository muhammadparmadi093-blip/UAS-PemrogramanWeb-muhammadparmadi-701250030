<?php
$judul = "Daftar Gaji Karyawan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Penggajian Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container"><span class="navbar-brand">Sistem Penggajian Karyawan</span></div>
</nav>
<main class="container my-4">
    <h2 class="h5"><?= $judul ?></h2>
    <table class="table table-bordered bg-white">
        <tr><th>NIK</th><th>Nama</th><th>Golongan</th><th>Gaji Pokok</th></tr>
        <tr><td colspan="4" class="text-center">Belum ada karyawan.</td></tr>
    </table>
</main>
</body>
</html>

Tutorial 2 
Karyawan 2

<?php
class Karyawan
{
    // Property private: hanya bisa diakses dari dalam class
    private $nik;
    private $nama;
    private $golongan;

    // Dijalankan otomatis saat object dibuat
    public function __construct($nik, $nama, $golongan)
    {
        $this->nik      = $nik;
        $this->nama     = $nama;
        $this->golongan = $golongan;
    }

    // Method untuk membaca property
    public function getNik()      { return $this->nik; }
    public function getNama()     { return $this->nama; }
    public function getGolongan() { return $this->golongan; }

    // switch-case: gaji pokok sesuai golongan
    public function getGajiPokok()
    {
        switch ($this->golongan) {
            case "A": return 5000000;
            case "B": return 4000000;
            default:  return 3000000;
        }
    }
}
