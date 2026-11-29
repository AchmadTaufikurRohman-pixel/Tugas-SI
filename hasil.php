<?php
require_once "functions.php";

$rows = $pdo->query("
    SELECT
        hs.id_siswa,
        hs.nilai_akhir,
        hs.peringkat,
        hs.status_seleksi
    FROM hasil_seleksi hs
    ORDER BY
        hs.peringkat ASC,
        hs.id_siswa ASC
")->fetchAll();
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Seleksi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="layout">

        <?php include "sidebar.php"; ?>

        <main class="main">
            <header>
                <div>
                    <p class="eyebrow">HASIL AKHIR</p>
                    <h1>Perangkingan Seleksi</h1>
                    <p class="muted">
                        Peringkat diurutkan dari nilai akhir SAW tertinggi.
                    </p>
                </div>

                <a class="button" href="proses.php">
                    Hitung Ulang
                </a>
            </header>

            <section class="panel">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>ID Siswa</th>
                                <th>Nilai Akhir</th>
                                <th>Status Seleksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!$rows): ?>

                                <tr>
                                    <td colspan="4" class="empty">
                                        Belum ada hasil. Jalankan perhitungan SAW terlebih dahulu.
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php foreach ($rows as $r): ?>
                                    <tr>
                                        <td>
                                            <span class="rank">
                                                <?= (int) $r['peringkat'] ?>
                                            </span>
                                        </td>

                                        <td>
                                            <b>
                                                <?= (int) $r['id_siswa'] ?>
                                            </b>
                                        </td>

                                        <td>
                                            <strong>
                                                <?= number_format((float) $r['nilai_akhir'], 6) ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="status">
                                                <?= h($r['status_seleksi']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <p class="muted footnote">
                Status seleksi disimpan sebagai “Menunggu” karena database belum
                menentukan batas kelulusan/jumlah siswa yang diterima.
            </p>

        </main>
    </div>
</body>

</html>