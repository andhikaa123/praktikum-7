<?php

require_once "includes/koneksi.php";
require_once "includes/helper.php";

$id = (int) ($_GET["id"] ?? 0);

$statement = $pdo->prepare(
    "SELECT * FROM buku WHERE id = :id"
);

$statement->execute(["id" => $id]);

$buku = $statement->fetch();

if ($buku === false) {
    exit("Buku tidak ditemukan.");
}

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
        $errors[] = "Tahun tidak valid.";
    }

    if ($stok === "" || !ctype_digit($stok)) {
        $errors[] = "Stok tidak valid.";
    }

    if (empty($errors)) {

        $statement = $pdo->prepare(
            "UPDATE buku
             SET judul = :judul,
                 penulis = :penulis,
                 tahun = :tahun,
                 stok = :stok
             WHERE id = :id"
        );

        $statement->execute([
            "judul" => $judul,
            "penulis" => $penulis,
            "tahun" => (int)$tahun,
            "stok" => (int)$stok,
            "id" => $id
        ]);

        header("Location: index.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Edit Buku</h1>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">

        <label>Judul</label>
        <input type="text" name="judul"
        value="<?= e($_POST["judul"] ?? $buku["judul"]) ?>" required>

        <label>Penulis</label>
        <input type="text" name="penulis"
        value="<?= e($_POST["penulis"] ?? $buku["penulis"]) ?>" required>

        <label>Tahun</label>
        <input type="number" name="tahun"
        value="<?= e($_POST["tahun"] ?? (string)$buku["tahun"]) ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0"
        value="<?= e($_POST["stok"] ?? (string)$buku["stok"]) ?>" required>

        <button type="submit">Update Buku</button>

    </form>

    <a href="index.php">Kembali</a>

</div>

</body>
</html>