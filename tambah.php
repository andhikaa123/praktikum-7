<?php

require_once "includes/koneksi.php";
require_once "includes/helper.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $tahun = trim($_POST["tahun"] ?? "");
    $stok = trim($_POST["stok"] ?? "");

    if ($judul === "") {
        $errors[] = "Judul wajib diisi.";
    }

    if ($penulis === "") {
        $errors[] = "Penulis wajib diisi.";
    }

    if (
        $tahun === "" ||
        !ctype_digit($tahun) ||
        (int)$tahun < 1 ||
        (int)$tahun > 65535
    ) {
        $errors[] = "Tahun harus berupa angka yang valid.";
    }

    if ($stok === "" || !ctype_digit($stok)) {
        $errors[] = "Stok harus berupa angka nol atau lebih.";
    }

    if (empty($errors)) {

        $statement = $pdo->prepare(
            "INSERT INTO buku (judul, penulis, tahun, stok)
             VALUES (:judul, :penulis, :tahun, :stok)"
        );

        $statement->execute([
            "judul" => $judul,
            "penulis" => $penulis,
            "tahun" => (int)$tahun,
            "stok" => (int)$stok
        ]);

        header("Location: index.php?sukses=1");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Tambah Buku</h1>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">

        <label>Judul Buku</label>
        <input type="text" name="judul"
               value="<?= e($_POST["judul"] ?? "") ?>" required>

        <label>Penulis</label>
        <input type="text" name="penulis"
               value="<?= e($_POST["penulis"] ?? "") ?>" required>

        <label>Tahun</label>
        <input type="number" name="tahun"
               value="<?= e($_POST["tahun"] ?? "") ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0"
               value="<?= e($_POST["stok"] ?? "0") ?>" required>

        <button type="submit">Simpan Buku</button>

    </form>

    <a href="index.php">Kembali</a>

</div>

</body>
</html>