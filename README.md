# SiAkad — Bagian KRS, Nilai, dan Profil Mahasiswa

Project ini merupakan pengembangan dari starter project SiAkad yang dilampirkan.
Bagian yang difokuskan adalah fitur KRS, input nilai, profil akademik, serta query
latihan Soal 2e, 2f, dan 2i.

## Fitur yang tersedia

- **KRS & Nilai / Profil Mahasiswa** (`public/mahasiswa.php`)
  - Memilih mahasiswa dan semester.
  - Melihat daftar mata kuliah yang diambil, SKS, nilai angka, dan nilai huruf.
  - Menambahkan mata kuliah ke KRS.
  - Menginput atau mengubah nilai.
  - Menampilkan total SKS per semester (Soal 2e).
  - Menampilkan daftar mahasiswa dengan total SKS lebih dari 8 pada semester terpilih (Soal 2e).
  - Menampilkan rata-rata nilai tertimbang seluruh semester untuk mahasiswa dengan nilai minimal 80 (Soal 2i).

- **Daftar Peserta Mata Kuliah** (`public/statistik.php`)
  - Memilih mata kuliah dan memfilter angkatan.
  - Menampilkan NIM, nama, dan nilai (Soal 2f).

## Teknologi
PHP Native, MySQL/MariaDB, PDO prepared statement, HTML, dan Bootstrap 5.

## Cara menjalankan
1. Ekstrak folder ZIP ke `htdocs` jika menggunakan XAMPP.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, lalu impor `database/01_schema_dan_data.sql`.
4. Impor `database/02_tambahan.sql` untuk membuat tabel login.
5. Salin `config/config.example.php` menjadi `config/config.php`, lalu sesuaikan host, nama database, username, dan password MySQL.
6. Buka `http://localhost/siakad-basdat-main/public/buat_admin.php` satu kali untuk membuat akun admin.
7. Login melalui `http://localhost/siakad-basdat-main/public/login.php`.

Akun awal:
- Username: `admin`
- Password: `admin123`

Setelah akun berhasil dibuat, hapus atau pindahkan `public/buat_admin.php` agar tidak dapat diakses lagi.

## Query yang relevan
Semua query berada di `app/models/Akademik.php` dan menggunakan prepared statement.

- Soal 2e: `mhsSksLebihDari()` dan `totalSksPerSemester()`
- Soal 2f: `pesertaMk()`
- Soal 2i: `mhsRataTertimbangMin()` dan `rataTertimbang()`

## Catatan
Struktur tabel inti `mahasiswa`, `dosen`, `matakuliah`, dan `krs` tidak diubah.
