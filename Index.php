<?php
require "Karyawan.php";
session_start(); // menyimpan data sementara

if (!isset($_SESSION["karyawan"])) {
    $_SESSION["karyawan"] = [
        new Karyawan("001", "Andi", "A", 10),
        new Karyawan("002", "Sari", "B", 0),
    ];
}

$pesan = "";

if (isset($_POST["ubah"])) {
    foreach ($_SESSION["karyawan"] as $k) {
        if ($k->getNik() === $_POST["ubah"]) {
            $k->ubahStatus();
            $pesan = "Status gaji diperbarui.";
        }
    }
} elseif (isset($_POST["nik"])) {
    $nik      = trim($_POST["nik"]);
    $nama     = trim($_POST["nama"]);
    $golongan = $_POST["golongan"];
    $lembur   = trim($_POST["lembur"]);

    $nikSama = false;
    foreach ($_SESSION["karyawan"] as $k) {
        if ($k->getNik() === $nik) {
            $nikSama = true;
        }
    }

    // Validasi
    if ($nik == "" || $nama == "" || $golongan == "" || $lembur == "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (strlen($nik) != 3) {
        $pesan = "NIK harus 3 karakter, contoh 003.";
    } elseif ($nikSama) {
        $pesan = "NIK sudah dipakai.";
    } elseif (!is_numeric($lembur) || $lembur < 0 || $lembur > 100) {
        $pesan = "Jam lembur harus angka 0 sampai 100.";
    } else {
        $_SESSION["karyawan"][] = new Karyawan($nik, $nama, $golongan, (int) $lembur);
        $pesan = "Karyawan berhasil ditambahkan.";
    }
}

function rupiah($angka)
{
    return "Rp " . number_format($angka, 0, ",", ".");
}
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
    <?php if ($pesan != ""): ?>
        <div class="alert alert-info"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="post" class="mb-4">
        <input name="nik" class="form-control mb-2" placeholder="NIK (003)">
        <input name="nama" class="form-control mb-2" placeholder="Nama">
        <select name="golongan" class="form-select mb-2">
            <option value="">Pilih Golongan</option>
            <option>A</option>
            <option>B</option>
            <option>C</option>
        </select>
        <input name="lembur" type="number" class="form-control mb-2" placeholder="Jam lembur">
        <button class="btn btn-primary">Tambah karyawan</button>
    </form>

    <table class="table table-bordered bg-white">
        <tr>
            <th>NIK</th><th>Nama</th><th>Golongan</th><th>Gaji Pokok</th>
            <th>Lembur</th><th>Total Gaji</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php foreach ($_SESSION["karyawan"] as $k): ?>
            <tr>
                <td><?= htmlspecialchars($k->getNik()) ?></td>
                <td><?= htmlspecialchars($k->getNama()) ?></td>
                <td><?= htmlspecialchars($k->getGolongan()) ?></td>
                <td><?= rupiah($k->getGajiPokok()) ?></td>
                <td><?= rupiah($k->getUangLembur()) ?></td>
                <td><?= rupiah($k->getTotalGaji()) ?></td>
                <td><?= $k->getStatus() ?></td>
                <td>
                    <form method="post">
                        <button name="ubah" value="<?= htmlspecialchars($k->getNik()) ?>" class="btn btn-sm btn-warning">
                            <?= $k->getStatus() == "Belum Dibayar" ? "Bayar" : "Batalkan" ?>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
