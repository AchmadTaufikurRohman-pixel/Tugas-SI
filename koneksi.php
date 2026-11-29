<?php
$koneksi = mysqli_connect("localhost", "root", "", "beasiswa_saw");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
