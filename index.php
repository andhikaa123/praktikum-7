<?php

require_once "includes/koneksi.php";
require_once "includes/helper.php";

$statement = $pdo->query(
    "SELECT * FROM buku ORDER BY judul ASC"
);

$daftarBuku = $statement->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Data Buku Perpustakaan</h1>

    <a href="tambah.php" class="btn">+ Tambah Buku</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($daftarBuku as $index => $buku): ?>

            <tr>
                <td><?= $index + 1 ?></td>

                <td><?= e($buku["judul"]) ?></td>

                <td><?= e($buku["penulis"]) ?></td>

                <td><?= e((string) $buku["tahun"]) ?></td>

                <td><?= e((string) $buku["stok"]) ?></td>

                <td>
                    <a href="edit.php?id=<?= (int) $buku["id"] ?>">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= (int) $buku["id"] ?>"
                       onclick="return confirm('Hapus buku ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

        </tbody>
    </table>

</div>

</body>
</html>