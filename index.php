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
