PANDUAN INSTALASI WEB SPK SELEKSI SISWA (METODE SAW)

1. Pastikan XAMPP (Apache dan MySQL) sudah berjalan.
2. Salin folder "web_seleksi_siswa" ke:
   C:\xampp\htdocs\
3. Buka phpMyAdmin: http://localhost/phpmyadmin
4. Import file db_seleksi_siswa.sql yang Anda miliki ke MySQL.
   Nama database harus: db_seleksi_siswa
5. Periksa config.php. Default XAMPP biasanya:
   host localhost, user root, password kosong.
6. Buka:
   http://localhost/web_seleksi_siswa/

MENU:
- Dashboard: ringkasan data.
- Data Penilaian: nilai tiap siswa, urut berdasarkan id_siswa.
- Hasil Normalisasi: nilai r_ij, urut berdasarkan id_siswa.
- Hasil Seleksi: nilai akhir dan peringkat tertinggi ke terendah.
- Proses Perhitungan SAW: mengisi ulang tabel normalisasi_paw dan hasil_seleksi.

RUMUS SAW:
Benefit: r_ij = x_ij / max(x_j)
Cost:    r_ij = min(x_j) / x_ij
Nilai akhir: V_i = jumlah (bobot_j * r_ij)

CATATAN PENTING:
- Struktur SQL yang diberikan berisi tabel siswa dengan kolom id_siswa saja.
  Karena tidak ada nama siswa/NISN, tampilan menggunakan ID siswa.
- Bobot dan atribut dibaca dari tabel kriteria. Pada dump Anda seluruh
  kriteria beratribut Benefit, sehingga seluruhnya diproses sebagai Benefit.
- Skor subkriteria juga digunakan apa adanya. Contohnya status rumah
  "Milik Sendiri" mempunyai skor 1 dan "Menumpang" skor 3 pada dump.
  Aplikasi tidak mengubah skor sumber tersebut.
- Status hasil_seleksi diatur "Menunggu" karena database belum memiliki
  aturan batas kelulusan atau jumlah penerima. Peringkat tetap dihitung.
- Siswa yang tidak mempunyai nilai untuk semua kriteria tidak ikut dihitung.
- Tombol proses akan menghapus isi lama normalisasi_paw dan hasil_seleksi,
  lalu mengisinya kembali secara otomatis. Proses menggunakan transaksi DB.

Jika ingin menetapkan status Lulus/Tidak Lulus, tentukan dahulu kuota atau
ambang batas kelulusan yang akan digunakan.
