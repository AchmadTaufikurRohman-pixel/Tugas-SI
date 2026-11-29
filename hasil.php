<?php
require "koneksi.php";
require "fungsi.php";

$judul = "Hasil Akhir";
$data = ambil_data($koneksi);
$perhitungan = hitung_saw($data);
$hasil = $perhitungan["hasil"];
$kuota = 50;

if (isset($_GET["ekspor"]) && $_GET["ekspor"] == "csv") {
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=hasil_perankingan_beasiswa.csv");
    $keluaran = fopen("php://output", "w");
    fprintf($keluaran, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($keluaran, ["Peringkat", "Alternatif", "Nilai Akhir", "Rekomendasi", "Nilai Raport", "Penghasilan Orang Tua", "Tanggungan", "Status Rumah", "Daya Listrik"]);

    foreach ($hasil as $baris) {
        $rekomendasi = ($baris["peringkat"] <= $kuota) ? "Direkomendasikan" : "Belum masuk kuota";
        fputcsv($keluaran, [
            $baris["peringkat"], "A" . $baris["id"], number_format($baris["nilai_akhir"], 4, ".", ""),
            $rekomendasi, $baris["nilai_raport"], $baris["penghasilan_ortu"], $baris["tanggungan"],
            $baris["status_rumah"], $baris["daya_listrik"]
        ]);
    }

    fclose($keluaran);
    exit;
}

require "header.php";
?>
<div class="kartu">
    <h2>Hasil Akhir dan Perankingan SAW</h2>
    <p>Data diurutkan berdasarkan nilai akhir tertinggi. Kuota rekomendasi awal pada program ini adalah <?php echo $kuota; ?> alternatif.</p>
    <div class="jangan-cetak" style="margin-bottom:15px;">
        <a href="hasil.php?ekspor=csv" class="tombol tombol-hijau">Ekspor untuk Excel (CSV)</a>
        <button onclick="window.print()" class="tombol">Cetak / Simpan PDF</button>
    </div>
    <div class="tabel-bungkus">
    <table>
        <thead>
            <tr><th>Peringkat</th><th>Alternatif</th><th>Nilai Akhir</th><th>Rekomendasi</th><th>Nilai Raport</th><th>Penghasilan Orang Tua</th><th>Tanggungan</th><th>Status Rumah</th><th>Daya Listrik</th></tr>
        </thead>
        <tbody>
        <?php if (count($hasil) == 0) { ?>
            <tr><td colspan="9">Belum ada data untuk dihitung.</td></tr>
        <?php } else { ?>
            <?php foreach ($hasil as $baris) {
                $rekomendasi = ($baris["peringkat"] <= $kuota) ? "Direkomendasikan" : "Belum masuk kuota";
            ?>
            <tr>
                <td><?php echo $baris["peringkat"]; ?></td>
                <td>A<?php echo $baris["id"]; ?></td>
                <td><?php echo number_format($baris["nilai_akhir"], 4, ",", "."); ?></td>
                <td><?php echo aman($rekomendasi); ?></td>
                <td><?php echo aman($baris["nilai_raport"]); ?></td>
                <td><?php echo rupiah($baris["penghasilan_ortu"]); ?></td>
                <td><?php echo aman($baris["tanggungan"]); ?></td>
                <td><?php echo aman($baris["status_rumah"]); ?></td>
                <td><?php echo aman($baris["daya_listrik"]); ?></td>
            </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
    </div>
    <p class="keterangan">Untuk mengubah kuota, ubah nilai variabel <code>$kuota = 3;</code> pada file hasil.php.</p>
</div>

<div class="kartu">
    <h2>Grafik Nilai Akhir</h2>
    <?php if (count($hasil) == 0) { ?>
        <p>Grafik akan tampil setelah data calon penerima ditambahkan.</p>
    <?php } else { ?>
        <div class="tabel-bungkus">
        <table>
            <thead><tr><th>Alternatif</th><th>Nilai Akhir</th><th>Visualisasi</th></tr></thead>
            <tbody>
            <?php foreach ($hasil as $baris) { ?>
            <tr>
                <td>A<?php echo $baris["id"]; ?></td>
                <td><?php echo number_format($baris["nilai_akhir"], 4, ",", "."); ?></td>
                <td style="min-width:180px;">
                    <div style="background:#e5eaf0;width:100%;height:18px;border-radius:3px;">
                        <div style="background:#477aa5;width:<?php echo max(0, min(100, $baris["nilai_akhir"] * 100)); ?>%;height:18px;border-radius:3px;"></div>
                    </div>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
        </div>
    <?php } ?>
</div>