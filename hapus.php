<?php

require_once "includes/koneksi.php";

$id = (int) ($_GET["id"] ?? 0);

$statement = $pdo->prepare(
    "DELETE FROM buku WHERE id = :id"
);

$statement->execute([
    "id" => $id
]);

header("Location: index.php");
exit;

?>