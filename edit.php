<?php
require "koneksi.php";
require "fungsi.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$query = mysqli_prepare($koneksi, "SELECT * FROM calon_beasiswa WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$data_awal = mysqli_fetch_assoc(mysqli_stmt_get_result($query));

if (!$data_awal) {
    header("Location: index.php");
    exit;
}

$judul = "Edit Data";
$nilai_raport = $data_awal["nilai_raport"];
$penghasilan_ortu = $data_awal["penghasilan_ortu"];
$tanggungan = $data_awal["tanggungan"];
$status_rumah = $data_awal["status_rumah"];
$daya_listrik = $data_awal["daya_listrik"];
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nilai_raport = $_POST["nilai_raport"] ?? "";
    $penghasilan_ortu = $_POST["penghasilan_ortu"] ?? "";
    $tanggungan = $_POST["tanggungan"] ?? "";
    $status_rumah = $_POST["status_rumah"] ?? "";
    $daya_listrik = $_POST["daya_listrik"] ?? "";

    if (!is_numeric($nilai_raport) || $nilai_raport < 0 || $nilai_raport > 100 ||
        !is_numeric($penghasilan_ortu) || $penghasilan_ortu < 0 ||
        !ctype_digit((string)$tanggungan) || $tanggungan < 1) {
        $pesan_error = "Periksa kembali nilai raport, penghasilan orang tua, dan jumlah tanggungan.";
    } else {
        $query = mysqli_prepare($koneksi, "UPDATE calon_beasiswa SET nilai_raport=?, penghasilan_ortu=?, tanggungan=?, status_rumah=?, daya_listrik=? WHERE id=?");
        mysqli_stmt_bind_param($query, "ssissi", $nilai_raport, $penghasilan_ortu, $tanggungan, $status_rumah, $daya_listrik, $id);

        if (mysqli_stmt_execute($query)) {
            $_SESSION["pesan"] = "Data berhasil diperbarui.";
            header("Location: index.php");
            exit;
        } else {
            $pesan_error = "Data gagal diperbarui.";
        }
    }
}

$judul = "Edit Data";
require "header.php";
?>
<div class="kartu">
    <h2>Edit Data Alternatif A<?php echo $id; ?></h2>
    <?php if ($pesan_error != "") echo '<p style="color:#b00020;">' . aman($pesan_error) . '</p>'; ?>
    <form method="post">
<div class="form-grup">
    <label>Nilai Raport (0 sampai 100)</label>
    <input type="number" name="nilai_raport" min="0" max="100" step="0.01" required value="<?php echo aman($nilai_raport); ?>">
</div>
<div class="form-grup">
    <label>Penghasilan Orang Tua per Bulan (Rp)</label>
    <input type="number" name="penghasilan_ortu" min="0" step="1000" required value="<?php echo aman($penghasilan_ortu); ?>">
</div>
<div class="form-grup">
    <label>Jumlah Tanggungan Keluarga</label>
    <input type="number" name="tanggungan" min="1" max="30" required value="<?php echo aman($tanggungan); ?>">
</div>
<div class="form-grup">
    <label>Status Kepemilikan Rumah</label>
    <select name="status_rumah" required>
        <?php
        $pilihan_rumah = ["Milik sendiri", "Kontrak", "Menumpang", "Lainnya"];
        foreach ($pilihan_rumah as $pilihan) {
            $terpilih = ($status_rumah == $pilihan) ? "selected" : "";
            echo '<option value="' . aman($pilihan) . '" ' . $terpilih . '>' . aman($pilihan) . '</option>';
        }
        ?>
    </select>
</div>
<div class="form-grup">
    <label>Daya Listrik</label>
    <select name="daya_listrik" required>
        <?php
        $pilihan_listrik = ["450 VA", "900 VA", "1300 VA", "2200 VA", "Di atas 2200 VA"];
        foreach ($pilihan_listrik as $pilihan) {
            $terpilih = ($daya_listrik == $pilihan) ? "selected" : "";
            echo '<option value="' . aman($pilihan) . '" ' . $terpilih . '>' . aman($pilihan) . '</option>';
        }
        ?>
    </select>
</div>

        <button type="submit" class="tombol">Simpan Perubahan</button>
        <a href="index.php" class="tombol tombol-abu">Kembali</a>
    </form>
</div>