<?php
require_once "functions.php";

$kriteria = $pdo->query("
    SELECT *
    FROM kriteria
    ORDER BY id_kriteria
")->fetchAll();

$rows = $pdo->query("
    SELECT
        s.id_siswa,
        k.id_kriteria,
        k.kode_kriteria,
        n.nilai_normalisasi
    FROM siswa s
    LEFT JOIN penilaian p ON p.id_siswa = s.id_siswa
    LEFT JOIN kriteria k ON k.id_kriteria = p.id_kriteria
    LEFT JOIN normalisasi_paw n ON n.id_penilaian = p.id_penilaian
    ORDER BY
        s.id_siswa,
        k.id_kriteria
")->fetchAll();

$data = [];

foreach ($rows as $r) {
    $id = (int) $r['id_siswa'];

    if (!isset($data[$id])) {
        $data[$id] = [];
    }

    if ($r['id_kriteria'] !== null) {
        $data[$id][(int) $r['id_kriteria']] = $r['nilai_normalisasi'];
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Normalisasi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="layout">

        <?php include "sidebar.php"; ?>

        <main class="main">
            <header>
                <div>
                    <p class="eyebrow">PROSES SAW</p>
                    <h1>Hasil Normalisasi</h1>
                    <p class="muted">
                        Nilai normalisasi rᵢⱼ ditampilkan menurut ID siswa.
                    </p>
                </div>

                <a class="button" href="proses.php">
                    Hitung Ulang
                </a>
            </header>

            <section class="notice">
                Jika data masih kosong, jalankan proses SAW terlebih dahulu.
                Normalisasi disimpan per data penilaian.
            </section>

            <section class="panel">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Siswa</th>

                                <?php foreach ($kriteria as $k): ?>
                                    <th>
                                        <?= h($k['kode_kriteria']) ?>
                                        <small>
                                            <?= h($k['nama_kriteria']) ?>
                                        </small>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($data as $id => $nilai): ?>
                                <tr>
                                    <td>
                                        <b><?= $id ?></b>
                                    </td>

                                    <?php foreach ($kriteria as $k): ?>
                                        <?php
                                        $v = $nilai[(int) $k['id_kriteria']] ?? null;
                                        ?>

                                        <td>
                                            <?= $v === null
                                                ? '<span class="missing">—</span>'
                                                : number_format((float) $v, 6)
                                            ?>
                                        </td>
                                    <?php endforeach; ?>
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