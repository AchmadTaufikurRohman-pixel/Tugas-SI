<?php
require "koneksi.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id > 0) {
    $query = mysqli_prepare($koneksi, "DELETE FROM isi WHERE id = ?");
    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);
    session_start();
    $_SESSION["pesan"] = "Data berhasil dihapus.";
}

header("Location: index.php");
exit;
?>
