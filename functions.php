<?php
require_once __DIR__ . "/config.php";

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function hitungSAW(PDO $pdo): void {
    $pdo->beginTransaction();
    try {
        $kriteria = $pdo->query("SELECT id_kriteria, kode_kriteria, nama_kriteria, bobot, atribut
                                 FROM kriteria ORDER BY id_kriteria")->fetchAll();
        if (!$kriteria) {
            throw new RuntimeException("Data kriteria belum tersedia.");
        }

        // Ambil nilai maksimum ideal dari seluruh pilihan subkriteria per kriteria.
        // Dengan cara ini, pembagi tidak bergantung pada nilai tertinggi yang kebetulan
        // muncul pada 300 siswa. Contoh: C1 tetap memakai maksimum 5 walaupun
        // tidak ada siswa yang memperoleh skor 5.
        $stmtMaksimum = $pdo->query(
            "SELECT id_kriteria, MAX(nilai) AS maksimum_ideal
             FROM sub_kriteria
             GROUP BY id_kriteria"
        );
        $maksimumIdeal = [];
        foreach ($stmtMaksimum->fetchAll() as $row) {
            $maksimumIdeal[(int)$row['id_kriteria']] = (float)$row['maksimum_ideal'];
        }

        // Ambil nilai penilaian. Nilai berasal dari tabel penilaian (hasil konversi subkriteria).
        $stmt = $pdo->query("SELECT p.id_penilaian, p.id_siswa, p.id_kriteria, p.nilai
                             FROM penilaian p
                             ORDER BY p.id_siswa, p.id_kriteria");
        $penilaian = $stmt->fetchAll();

        // Pastikan setiap siswa mempunyai satu nilai untuk seluruh kriteria.
        $jumlahKriteria = count($kriteria);
        $perSiswa = [];
        $nilaiEkstrem = [];
        foreach ($kriteria as $k) {
            $nilaiEkstrem[$k['id_kriteria']] = [
                'max' => null,
                'min' => null
            ];
        }

        foreach ($penilaian as $p) {
            $kid = (int)$p['id_kriteria'];
            $nilai = (float)$p['nilai'];
            if (!isset($nilaiEkstrem[$kid])) continue;

            $perSiswa[(int)$p['id_siswa']][$kid] = $p;
            $nilaiEkstrem[$kid]['max'] = $nilaiEkstrem[$kid]['max'] === null
                ? $nilai : max($nilaiEkstrem[$kid]['max'], $nilai);
            $nilaiEkstrem[$kid]['min'] = $nilaiEkstrem[$kid]['min'] === null
                ? $nilai : min($nilaiEkstrem[$kid]['min'], $nilai);
        }

        // Hitung r_ij dan simpan satu baris untuk setiap penilaian.
        $pdo->exec("DELETE FROM normalisasi_paw");
        $insertNorm = $pdo->prepare(
            "INSERT INTO normalisasi_paw (id_penilaian, nilai_normalisasi)
             VALUES (:id_penilaian, :nilai_normalisasi)"
        );
        $hasil = [];

        foreach ($perSiswa as $idSiswa => $baris) {
            // Siswa yang belum mempunyai seluruh kriteria tidak dihitung.
            if (count($baris) !== $jumlahKriteria) continue;

            $total = 0.0;
            foreach ($kriteria as $k) {
                $kid = (int)$k['id_kriteria'];
                $nilai = (float)$baris[$kid]['nilai'];
                $min = $nilaiEkstrem[$kid]['min'];

                if ($min === null) {
                    throw new RuntimeException("Tidak ada nilai untuk kriteria " . $k['nama_kriteria']);
                }

                // Benefit memakai maksimum ideal dari tabel sub_kriteria.
                // Cost tetap memakai rumus SAW: nilai minimum aktual / nilai siswa.
                if ($k['atribut'] === 'Cost') {
                    if ($nilai == 0.0) {
                        throw new RuntimeException("Nilai Cost tidak boleh 0.");
                    }
                    $normal = $min / $nilai;
                } else {
                    if (!isset($maksimumIdeal[$kid]) || $maksimumIdeal[$kid] == 0.0) {
                        throw new RuntimeException("Maksimum ideal belum tersedia untuk kriteria " . $k['nama_kriteria']);
                    }
                    $normal = $nilai / $maksimumIdeal[$kid];
                }

                $insertNorm->execute([
                    ':id_penilaian' => $baris[$kid]['id_penilaian'],
                    ':nilai_normalisasi' => round($normal, 6)
                ]);
                $total += $normal * (float)$k['bobot'];
            }
            $hasil[$idSiswa] = $total;
        }

        // Perbarui hasil seleksi setiap kali proses SAW dijalankan.
        $pdo->exec("DELETE FROM hasil_seleksi");
        arsort($hasil, SORT_NUMERIC);
        $insertHasil = $pdo->prepare(
            "INSERT INTO hasil_seleksi (id_siswa, nilai_akhir, peringkat, status_seleksi)
             VALUES (:id_siswa, :nilai_akhir, :peringkat, 'Menunggu')"
        );
        $peringkat = 1;
        foreach ($hasil as $idSiswa => $total) {
            $insertHasil->execute([
                ':id_siswa' => $idSiswa,
                ':nilai_akhir' => round($total, 6),
                ':peringkat' => $peringkat
            ]);
            $peringkat++;
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
