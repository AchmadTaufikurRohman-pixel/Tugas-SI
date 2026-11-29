<?php
require "koneksi.php";
require "fungsi.php";

$judul = "Hasil Normalisasi";
$data = ambil_data($koneksi);
$perhitungan = hitung_saw($data);
require "header.php";
?>
<div class="kartu">
    <h2>Hasil Normalisasi Metode SAW</h2>
    <p class="keterangan">Status rumah dan daya listrik dikonversi menjadi skor terlebih dahulu. Bobot awal masing-masing kriteria adalah 0,20.</p>
    <div class="tabel-bungkus">
    <table>
        <thead>
            <tr>
                <th>Alternatif</th><th>Nilai Raport</th><th>Penghasilan Orang Tua</th>
                <th>Tanggungan</th><th>Status Rumah</th><th>Skor Rumah</th>
                <th>Daya Listrik</th><th>Skor Listrik</th><th>R1</th><th>R2</th><th>R3</th><th>R4</th><th>R5</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($perhitungan["normalisasi"]) == 0) { ?>
            <tr><td colspan="13">Belum ada data untuk dihitung.</td></tr>
        <?php } else { ?>
            <?php foreach ($perhitungan["normalisasi"] as $baris) { ?>
            <tr>
                <td>A<?php echo $baris["id"]; ?></td>
                <td><?php echo aman($baris["nilai_raport"]); ?></td>
                <td><?php echo rupiah($baris["penghasilan_ortu"]); ?></td>
                <td><?php echo aman($baris["tanggungan"]); ?></td>
                <td><?php echo aman($baris["status_rumah"]); ?></td>
                <td><?php echo $baris["skor_rumah"]; ?></td>
                <td><?php echo aman($baris["daya_listrik"]); ?></td>
                <td><?php echo $baris["skor_listrik"]; ?></td>
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                    <td><?php echo number_format($baris["r" . $i], 4, ",", "."); ?></td>
                <?php } ?>
            </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
    </div>
    <h3>Bobot Kriteria</h3>
    <table>
        <tr><th>Kode</th><th>Kriteria</th><th>Bobot</th><th>Jenis</th></tr>
        <tr><td>C1</td><td>Nilai Raport</td><td>0,20</td><td>Benefit</td></tr>
        <tr><td>C2</td><td>Penghasilan Orang Tua</td><td>0,20</td><td>Cost</td></tr>
        <tr><td>C3</td><td>Jumlah Tanggungan Keluarga</td><td>0,20</td><td>Benefit</td></tr>
        <tr><td>C4</td><td>Status Kepemilikan Rumah (skor)</td><td>0,20</td><td>Benefit</td></tr>
        <tr><td>C5</td><td>Daya Listrik (skor)</td><td>0,20</td><td>Benefit</td></tr>
    </table>
</div>