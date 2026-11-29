<?php
require "koneksi.php";
require "fungsi.php";

$judul = "Dashboard";
$data = ambil_data($koneksi);
$perhitungan = hitung_saw($data);
$hasil = $perhitungan["hasil"];
$jumlah_data = count($data);
$nilai_tertinggi = 0;

if (count($hasil) > 0) {
    $nilai_tertinggi = $hasil[0]["nilai_akhir"];
}

require "header.php";
?>
<div class="judul-halaman">
    <h1>Data Calon Penerima Beasiswa Kurang Mampu</h1>
    <p>Kelola data calon penerima dan lihat hasil perhitungan menggunakan metode SAW.</p>
</div>

<div class="ringkasan">
    <div class="kartu">
        Jumlah Data Calon Penerima
        <div class="angka"><?php echo $jumlah_data; ?></div>
    </div>
    <div class="kartu">
        Nilai Akhir Tertinggi
        <div class="angka"><?php echo count($hasil) > 0 ? number_format($nilai_tertinggi, 4, ',', '.') : '-'; ?></div>
    </div>
</div>

<div class="kartu">
    <h2>Data Calon Penerima Beasiswa</h2>
    <div class="jangan-cetak" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:15px;">
        <input type="text" id="pencarian" placeholder="Cari data berdasarkan kriteria..." style="max-width:380px;">
        <select id="pengurutan" style="max-width:260px;">
            <option value="0">Urutan nomor</option>
            <option value="1">Nilai raport tertinggi</option>
            <option value="2">Penghasilan terendah</option>
            <option value="3">Tanggungan terbanyak</option>
        </select>
        <a href="tambah.php" class="tombol">Tambah Data</a>
    </div>

    <div class="tabel-bungkus">
    <table id="tabelData">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nilai Raport</th>
                <th>Penghasilan Orang Tua</th>
                <th>Jumlah Tanggungan Keluarga</th>
                <th>Status Kepemilikan Rumah</th>
                <th>Daya Listrik</th>
                <th>Status Penerimaan Beasiswa</th>
                <th class="jangan-cetak">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($data) == 0) { ?>
            <tr><td colspan="8">Belum ada data. Silakan pilih Tambah Data.</td></tr>
        <?php } else { ?>
            <?php foreach ($data as $nomor => $baris) {
                $peringkat = 0;
                foreach ($hasil as $item) {
                    if ($item["id"] == $baris["id"]) {
                        $peringkat = $item["peringkat"];
                        break;
                    }
                }
                $rekomendasi = ($peringkat > 0 && $peringkat <= 3);
            ?>
            <tr>
                <td><?php echo $nomor + 1; ?></td>
                <td><?php echo aman($baris["nilai_raport"]); ?></td>
                <td><?php echo rupiah($baris["penghasilan_ortu"]); ?></td>
                <td><?php echo aman($baris["tanggungan"]); ?></td>
                <td><?php echo aman($baris["status_rumah"]); ?></td>
                <td><?php echo aman($baris["daya_listrik"]); ?></td>
                <td><?php echo $rekomendasi ? "Direkomendasikan" : "Belum masuk kuota"; ?></td>
                <td class="jangan-cetak">
                    <a class="tombol tombol-kecil" href="edit.php?id=<?php echo $baris["id"]; ?>">Edit</a>
                    <a class="tombol tombol-merah tombol-kecil" href="hapus.php?id=<?php echo $baris["id"]; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        <?php } ?>
        </tbody>
    </table>
    </div>
    <p class="keterangan">Kode alternatif menggunakan A diikuti ID data. Dashboard saat ini memakai kuota contoh 3 calon penerima; sesuaikan dengan kuota sekolah.</p>
</div>

<script>
var tabel = document.getElementById("tabelData").getElementsByTagName("tbody")[0];
var kolomAwal = Array.from(tabel.rows);

document.getElementById("pencarian").addEventListener("keyup", function() {
    var kata = this.value.toLowerCase();
    for (var i = 0; i < tabel.rows.length; i++) {
        tabel.rows[i].style.display = tabel.rows[i].innerText.toLowerCase().includes(kata) ? "" : "none";
    }
});

document.getElementById("pengurutan").addEventListener("change", function() {
    var urutan = this.value;
    var baris = Array.from(tabel.rows);

    baris.sort(function(a, b) {
        if (urutan == "1") return parseFloat(b.cells[1].innerText) - parseFloat(a.cells[1].innerText);
        if (urutan == "2") {
            var nilaiA = parseInt(a.cells[2].innerText.replace(/[^0-9]/g, "")) || 0;
            var nilaiB = parseInt(b.cells[2].innerText.replace(/[^0-9]/g, "")) || 0;
            return nilaiA - nilaiB;
        }
        if (urutan == "3") return parseInt(b.cells[3].innerText) - parseInt(a.cells[3].innerText);
        return parseInt(a.cells[0].innerText) - parseInt(b.cells[0].innerText);
    });

    for (var i = 0; i < baris.length; i++) tabel.appendChild(baris[i]);
});
</script>