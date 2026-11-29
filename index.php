<?php
require_once "functions.php";

$totalSiswa = (int) $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$totalPenilaian = (int) $pdo->query("SELECT COUNT(*) FROM penilaian")->fetchColumn();
$totalHasil = (int) $pdo->query("SELECT COUNT(*) FROM hasil_seleksi")->fetchColumn();
$totalKriteria = (int) $pdo->query("SELECT COUNT(*) FROM kriteria")->fetchColumn();
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPK Seleksi Siswa - SAW</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="layout">

        <aside class="sidebar">
            <div class="brand">
                SPK <span>SELEKSI SISWA</span>
            </div>

            <nav>
                <a class="active" href="index.php">Dashboard</a>
                <a href="penilaian.php">Data Penilaian</a>
                <a href="normalisasi.php">Hasil Normalisasi</a>
                <a href="hasil.php">Hasil Seleksi</a>
                <a href="proses.php">Proses Perhitungan SAW</a>
            </nav>

            <div class="side-note">
                Metode Simple Additive Weighting
            </div>
        </aside>

        <main class="main">
            <header>
                <div>
                    <p class="eyebrow">SISTEM PENDUKUNG KEPUTUSAN</p>
                    <h1>Dashboard</h1>
                    <p class="muted">Ringkasan data seleksi siswa.</p>
                </div>
            </header>

            <section class="cards">
                <div class="card">
                    <span>Total Siswa</span>
                    <strong><?= $totalSiswa ?></strong>
                </div>

                <div class="card">
                    <span>Data Penilaian</span>
                    <strong><?= $totalPenilaian ?></strong>
                </div>

                <div class="card">
                    <span>Kriteria</span>
                    <strong><?= $totalKriteria ?></strong>
                </div>

                <div class="card">
                    <span>Hasil Seleksi</span>
                    <strong><?= $totalHasil ?></strong>
                </div>
            </section>

            <section class="panel">
                <h2>Alur Pengolahan</h2>

                <div class="steps">
                    <div>
                        <b>01</b>
                        <strong>Data Penilaian</strong>
                        <p>Nilai siswa berdasarkan setiap kriteria.</p>
                    </div>

                    <div>
                        <b>02</b>
                        <strong>Normalisasi</strong>
                        <p>Konversi nilai dengan rumus SAW.</p>
                    </div>

                    <div>
                        <b>03</b>
                        <strong>Perangkingan</strong>
                        <p>Jumlah nilai normalisasi dikali bobot.</p>
                    </div>
                </div>

                <a class="button" href="proses.php">
                    Jalankan Perhitungan SAW
                </a>
            </section>

            <section class="panel">
                <h2>Bobot Kriteria</h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Kriteria</th>
                                <th>Bobot</th>
                                <th>Atribut</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($pdo->query("SELECT * FROM kriteria ORDER BY id_kriteria") as $k): ?>
                                <tr>
                                    <td><?= h($k['kode_kriteria']) ?></td>
                                    <td><?= h($k['nama_kriteria']) ?></td>
                                    <td><?= number_format((float) $k['bobot'], 4) ?></td>
                                    <td><?= h($k['atribut']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
</body>

</html>