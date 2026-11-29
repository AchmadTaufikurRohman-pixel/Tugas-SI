<?php
require_once "functions.php";

$pesan = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        hitungSAW($pdo);

        $jumlah = (int) $pdo->query("
            SELECT COUNT(*)
            FROM hasil_seleksi
        ")->fetchColumn();

        $pesan = "Perhitungan SAW berhasil. Normalisasi dan hasil seleksi diperbarui untuk {$jumlah} siswa.";

    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proses SAW</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="layout">

        <?php include "sidebar.php"; ?>

        <main class="main">
            <header>
                <div>
                    <p class="eyebrow">OTOMATISASI</p>
                    <h1>Proses Perhitungan SAW</h1>
                    <p class="muted">
                        Mengisi tabel normalisasi_paw dan hasil_seleksi secara otomatis.
                    </p>
                </div>
            </header>

            <?php if ($pesan): ?>
                <div class="success">
                    <?= h($pesan) ?>
                    <a href="hasil.php">Lihat hasil seleksi</a>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error">
                    Gagal memproses: <?= h($error) ?>
                </div>
            <?php endif; ?>

            <section class="panel">
                <h2>Langkah perhitungan</h2>

                <ol class="formula-list">
                    <li>
                        Mengambil nilai setiap siswa dari tabel
                        <code>penilaian</code>.
                    </li>

                    <li>
                        Menghitung nilai maksimum/minimum tiap kriteria.
                    </li>

                    <li>
                        Benefit:
                        <code>r = nilai / nilai maksimum</code>.
                    </li>

                    <li>
                        Cost:
                        <code>r = nilai minimum / nilai</code>.
                    </li>

                    <li>
                        Menghitung nilai akhir:
                        <code>V = Σ (bobot × normalisasi)</code>.
                    </li>

                    <li>
                        Mengurutkan nilai akhir terbesar untuk menentukan peringkat.
                    </li>
                </ol>

                <form
                    method="post"
                    onsubmit="return confirm('Jalankan ulang perhitungan SAW? Data normalisasi dan hasil seleksi lama akan diganti.');"
                >
                    <button class="button" type="submit">
                        Jalankan Perhitungan SAW
                    </button>
                </form>
            </section>

            <section class="panel">
                <h2>Catatan</h2>

                <p>
                    Setiap kali tombol dijalankan, data lama pada
                    <code>normalisasi_paw</code> dan <code>hasil_seleksi</code>
                    dihapus lalu dihitung ulang dalam satu transaksi database.
                    Siswa yang belum memiliki nilai lengkap untuk seluruh
                    kriteria tidak dimasukkan ke perangkingan.
                </p>

                <p>
                    Bobot yang digunakan berasal langsung dari tabel
                    <code>kriteria</code>.
                </p>
            </section>

        </main>
    </div>
</body>

</html>