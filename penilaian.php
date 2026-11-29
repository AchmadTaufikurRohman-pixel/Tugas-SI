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
        p.nilai,
        sk.nama_subkriteria
    FROM siswa s
    LEFT JOIN penilaian p ON p.id_siswa = s.id_siswa
    LEFT JOIN kriteria k ON k.id_kriteria = p.id_kriteria
    LEFT JOIN sub_kriteria sk ON sk.id_subkriteria = p.id_subkriteria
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
        $data[$id][(int) $r['id_kriteria']] = $r;
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Penilaian</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="layout">

        <?php include "sidebar.php"; ?>

        <main class="main">
            <header>
                <div>
                    <p class="eyebrow">DATA AWAL</p>
                    <h1>Penilaian Siswa</h1>
                    <p class="muted">
                        Urutan berdasarkan ID siswa, kemudian nilai tiap kriteria.
                    </p>
                </div>
            </header>

            <section class="panel">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Siswa</th>

                                <?php foreach ($kriteria as $k): ?>
                                    <th>
                                        <?= h($k['nama_kriteria']) ?>
                                        <small>
                                            <?= h($k['kode_kriteria']) ?>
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
                                            <?php if ($v): ?>

                                                <b>
                                                    <?= number_format((float) $v['nilai'], 2) ?>
                                                </b>

                                                <small>
                                                    <?= h($v['nama_subkriteria']) ?>
                                                </small>

                                            <?php else: ?>

                                                <span class="missing">
                                                    Belum dinilai
                                                </span>

                                            <?php endif; ?>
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