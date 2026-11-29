<?php
function aman($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

function ambil_data($koneksi)
{
    $data = [];
    $query = mysqli_query($koneksi, "SELECT * FROM calon_beasiswa ORDER BY id ASC");

    while ($baris = mysqli_fetch_assoc($query)) {
        $data[] = $baris;
    }

    return $data;
}

function skor_rumah($status)
{
    if ($status == "Milik sendiri") {
        return 1;
    } elseif ($status == "Kontrak") {
        return 3;
    } elseif ($status == "Menumpang") {
        return 4;
    } else {
        return 2;
    }
}

function skor_listrik($daya)
{
    if ($daya == "450 VA") {
        return 4;
    } elseif ($daya == "900 VA") {
        return 3;
    } elseif ($daya == "1300 VA") {
        return 2;
    } else {
        return 1;
    }
}

function hitung_saw($data)
{
    $normalisasi = [];
    $hasil = [];

    if (count($data) == 0) {
        return ["normalisasi" => $normalisasi, "hasil" => $hasil];
    }

    $maks_raport = 0;
    $min_penghasilan = null;
    $maks_tanggungan = 0;
    $maks_rumah = 0;
    $maks_listrik = 0;

    foreach ($data as $baris) {
        if ($baris["nilai_raport"] > $maks_raport) {
            $maks_raport = $baris["nilai_raport"];
        }

        if ($min_penghasilan === null || $baris["penghasilan_ortu"] < $min_penghasilan) {
            $min_penghasilan = $baris["penghasilan_ortu"];
        }

        if ($baris["tanggungan"] > $maks_tanggungan) {
            $maks_tanggungan = $baris["tanggungan"];
        }

        if (skor_rumah($baris["status_rumah"]) > $maks_rumah) {
            $maks_rumah = skor_rumah($baris["status_rumah"]);
        }

        if (skor_listrik($baris["daya_listrik"]) > $maks_listrik) {
            $maks_listrik = skor_listrik($baris["daya_listrik"]);
        }
    }

    foreach ($data as $baris) {
        $nilai_raport = (float)$baris["nilai_raport"];
        $penghasilan = (float)$baris["penghasilan_ortu"];
        $tanggungan = (int)$baris["tanggungan"];
        $rumah = skor_rumah($baris["status_rumah"]);
        $listrik = skor_listrik($baris["daya_listrik"]);

        $r1 = ($maks_raport > 0) ? $nilai_raport / $maks_raport : 0;

        if ($penghasilan == 0) {
            $r2 = ($min_penghasilan == 0) ? 1 : 0;
        } else {
            $r2 = $min_penghasilan / $penghasilan;
        }

        $r3 = ($maks_tanggungan > 0) ? $tanggungan / $maks_tanggungan : 0;
        $r4 = ($maks_rumah > 0) ? $rumah / $maks_rumah : 0;
        $r5 = ($maks_listrik > 0) ? $listrik / $maks_listrik : 0;

        $nilai_akhir = ($r1 * 0.20) + ($r2 * 0.20) + ($r3 * 0.20) + ($r4 * 0.20) + ($r5 * 0.20);

        $normalisasi[] = [
            "id" => $baris["id"],
            "nilai_raport" => $nilai_raport,
            "penghasilan_ortu" => $penghasilan,
            "tanggungan" => $tanggungan,
            "status_rumah" => $baris["status_rumah"],
            "daya_listrik" => $baris["daya_listrik"],
            "skor_rumah" => $rumah,
            "skor_listrik" => $listrik,
            "r1" => $r1,
            "r2" => $r2,
            "r3" => $r3,
            "r4" => $r4,
            "r5" => $r5
        ];

        $hasil[] = [
            "id" => $baris["id"],
            "nilai_akhir" => $nilai_akhir,
            "nilai_raport" => $nilai_raport,
            "penghasilan_ortu" => $penghasilan,
            "tanggungan" => $tanggungan,
            "status_rumah" => $baris["status_rumah"],
            "daya_listrik" => $baris["daya_listrik"]
        ];
    }

    for ($i = 0; $i < count($hasil); $i++) {
        for ($j = $i + 1; $j < count($hasil); $j++) {
            if ($hasil[$j]["nilai_akhir"] > $hasil[$i]["nilai_akhir"]) {
                $sementara = $hasil[$i];
                $hasil[$i] = $hasil[$j];
                $hasil[$j] = $sementara;
            }
        }
    }

    $peringkat = 1;
    foreach ($hasil as $i => $baris) {
        $hasil[$i]["peringkat"] = $peringkat;
        $peringkat++;
    }

    return ["normalisasi" => $normalisasi, "hasil" => $hasil];
}
?>