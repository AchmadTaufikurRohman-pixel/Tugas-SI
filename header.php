<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($judul)) {
    $judul = "Sistem Beasiswa SAW";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo aman($judul); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="bagian-atas">
    <div class="wadah">
        <a class="logo" href="index.php">Beasiswa SAW</a>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="tambah.php">Tambah Data</a>
            <a href="normalisasi.php">Hasil Normalisasi</a>
            <a href="hasil.php">Hasil Akhir</a>
        </nav>
    </div>
</header>
<main class="wadah isi">
<?php
if (isset($_SESSION["pesan"])) {
    echo '<div class="pesan">' . aman($_SESSION["pesan"]) . '</div>';
    unset($_SESSION["pesan"]);
}
?>