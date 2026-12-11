# SiAkad — Sistem Informasi Akademik

Aplikasi web untuk mengelola data akademik tingkat program studi: data mahasiswa, dosen, mata kuliah, pengisian KRS, pengelolaan nilai, serta statistik mata kuliah. Dibuat sebagai mini proyek **Kasus 2 (SiAkad)** mata kuliah **Basis Data Lanjut**, Program Studi Manajemen Informatika, Fakultas Vokasi, Universitas Negeri Surabaya (2026).

Aplikasi ini merupakan kelanjutan dari query SQL Soal 2a–2j yang sebelumnya dijalankan lewat konsol, lalu diintegrasikan ke dalam halaman web interaktif.

## Tautan

- **Repositori:** https://github.com/Kaival4/siakad-basdat
- **Video demo:** https://drive.google.com/drive/folders/127tpStJYpvzGH61wtdw3NGxzSy8QEYn6

## Fitur

| Halaman | Fitur | Soal |
| --- | --- | --- |
| Login | Autentikasi admin, pesan galat bila username atau password salah | — |
| Dashboard | Kartu ringkasan dan grafik jumlah mahasiswa per program studi (Chart.js) | 2a |
| Master Data | Daftar mata kuliah dan dosen pengampu, beban mengajar dosen (minimal 2 MK), aturan hapus data | 2b, 2d |
| KRS & Nilai | Profil mahasiswa, tabel KRS, tambah mata kuliah, ubah nilai, total SKS, rata-rata tertimbang | 2e, 2i |
| Statistik MK | Rata-rata nilai, daftar peserta dengan filter angkatan, ringkasan per MK, MK tanpa peserta, daftar tidak lulus | 2c, 2f, 2g, 2h, 2j |

## Teknologi

| Komponen | Yang dipakai |
| --- | --- |
| Basis data | MySQL/MariaDB, database `db_akademik` (4 tabel inti + tabel `users`) |
| Backend | PHP native dengan PDO (prepared statement) |
| Frontend | HTML, CSS (Bootstrap 5 dan CSS sendiri bertema hijau-emas), JavaScript, Chart.js |
| Kontrol versi | Git dan GitHub (satu cabang per anggota, digabung ke `main`) |
| Server pengembangan | Server bawaan PHP atau XAMPP |

### Arsitektur

Aplikasi memakai arsitektur tiga lapis (three-tier):

1. **Presentasi:** peramban menampilkan antarmuka (HTML, CSS, JavaScript, Chart.js) dan mengirim permintaan.
2. **Logika aplikasi:** halaman PHP di folder `public/` meneruskan permintaan ke fungsi-fungsi di `app/models/Akademik.php`, yang memuat seluruh query SQL beserta komentar kode soal.
3. **Basis data:** model berkomunikasi dengan MySQL lewat PDO, hasilnya dikembalikan ke halaman PHP untuk ditampilkan.

## Struktur Basis Data

| Tabel | Kolom | Keterangan |
| --- | --- | --- |
| `mahasiswa` | `nim` (PK), `nama`, `prodi`, `angkatan` | Data mahasiswa |
| `dosen` | `nidn` (PK), `nama_dosen`, `email` | Data dosen |
| `matakuliah` | `kode_mk` (PK), `nama_mk`, `sks`, `nidn` (FK ke `dosen`) | Satu mata kuliah diampu satu dosen |
| `krs` | `nim`, `kode_mk`, `semester` (PK gabungan), `nilai_angka` | Relasi M:N mahasiswa dan mata kuliah per semester |
| `users` | `id` (PK), `username`, `password_hash`, `role` | Akun login (tabel tambahan) |

Primary key `krs` adalah gabungan `nim`, `kode_mk`, dan `semester`, sehingga mahasiswa bisa mengulang mata kuliah di semester berbeda, tetapi tidak bisa mengambil mata kuliah yang sama dua kali di semester yang sama. Struktur tabel inti tidak diubah dari skrip latihan; hanya `users` yang ditambahkan.

## Aturan Bisnis

1. **KRS ganda ditolak.** Mata kuliah yang sudah diambil pada semester yang sama tidak bisa ditambahkan lagi.
2. **Batas SKS.** Total SKS dalam satu semester maksimal 24. Nilai batas dapat diubah di `config.php`.
3. **Nilai kosong.** Nilai `NULL` tidak ikut dihitung dalam rata-rata dan ditampilkan sebagai `-`.
4. **Pembatasan hapus.** Dosen yang masih mengampu mata kuliah dan mata kuliah yang sudah dipakai di KRS tidak dapat dihapus.
5. **MK tanpa peserta.** Tetap tampil di tabel statistik dengan penanda abu-abu.
6. **Kelulusan.** Lulus bila nilai minimal 55. Batas ini bisa diubah dari halaman Statistik MK.

## Query per Soal

Seluruh query ada di `app/models/Akademik.php`, diberi komentar kode soal, ditulis **tanpa subquery**, dan menerima masukan lewat **prepared statement**.

| Soal | Deskripsi | Konsep |
| --- | --- | --- |
| 2a | Jumlah mahasiswa per program studi | COUNT, GROUP BY |
| 2b | Mata kuliah dan dosen pengampu | INNER JOIN |
| 2c | Rata-rata nilai per mata kuliah | AVG, ROUND, ORDER BY |
| 2d | Dosen dengan minimal 2 mata kuliah | GROUP BY, HAVING |
| 2e | Mahasiswa dengan total SKS lebih dari 8 pada semester | JOIN tiga tabel, SUM, HAVING |
| 2f | Peserta mata kuliah dengan filter angkatan | JOIN, seleksi, ORDER BY |
| 2g | Nilai tertinggi, terendah, dan jumlah peserta | MAX, MIN, COUNT |
| 2h | Mata kuliah tanpa peserta | LEFT JOIN (syarat semester di `ON`, bukan `WHERE`) |
| 2i | Rata-rata nilai tertimbang SKS minimal 80 | SUM(nilai × sks) / SUM(sks) |
| 2j | Mata kuliah dengan minimal 2 mahasiswa tidak lulus | WHERE, HAVING |

> Catatan: tanda `?` pada query di kode adalah placeholder prepared statement. Bila ingin menjalankan query langsung di phpMyAdmin, ganti `?` dengan nilai sebenarnya (misalnya `'2026/2027 Ganjil'`, `55`, atau `2`).

## Instalasi dan Menjalankan

### Prasyarat

- PHP 8.x dengan ekstensi PDO MySQL
- MySQL atau MariaDB
- XAMPP (opsional, bisa memakai server bawaan PHP)

### Langkah

1. **Clone repositori**

   ```bash
   git clone https://github.com/Kaival4/siakad-basdat.git
   ```

   Jika memakai XAMPP, letakkan folder hasil clone di `C:\xampp\htdocs\` sehingga path-nya menjadi `C:\xampp\htdocs\siakad-basdat`. Pastikan tidak ada folder yang bersarang dua kali.

2. **Buat database.** Nyalakan Apache dan MySQL, buka phpMyAdmin, lalu buat database `db_akademik`.

3. **Impor skrip basis data** (tabel dan data awal) ke `db_akademik`, tanpa mengubah struktur tabel inti.

4. **Buat `config.php`.** Berkas ini berisi kredensial basis data dan batas SKS, dan tidak ikut ter-commit (masuk `.gitignore`). Isi sesuai lingkungan masing-masing: host, nama database (`db_akademik`), username, password, dan batas SKS (default 24).

5. **Buat akun admin pertama** dengan membuka `buat_admin.php` di peramban satu kali.

   > **Penting:** hapus `buat_admin.php` setelah akun admin dibuat agar tidak disalahgunakan.

6. **Jalankan aplikasi.**

   - Dengan XAMPP: buka `http://localhost/siakad-basdat/public/login.php`
   - Dengan server bawaan PHP, dari folder project:

     ```bash
     php -S localhost:8000 -t public
     ```

     lalu buka `http://localhost:8000/login.php`

### Troubleshooting

| Masalah | Penyebab umum | Solusi |
| --- | --- | --- |
| `Not Found` pada `login.php` | Folder project tidak berada di `htdocs`, bersarang dua kali, atau namanya berbeda | Cek lokasi dan nama folder, lalu sesuaikan URL |
| Galat koneksi database | `config.php` belum dibuat atau kredensial salah | Periksa isi `config.php` dan pastikan MySQL menyala |
| Query error `?` di phpMyAdmin | Placeholder prepared statement dijalankan mentah | Ganti `?` dengan nilai asli |
| Statistik kosong | Filter semester tidak cocok dengan data | Pastikan semester berformat `2026/2027 Ganjil` |

## Transaksi dan Integritas Data

Pengisian KRS dijalankan dalam satu transaksi (`beginTransaction`, `commit`, `rollBack`). Jika total SKS melebihi batas atau terjadi pelanggaran lain, transaksi dibatalkan dan pengguna menerima pesan yang jelas, misalnya:

- `Ditolak: total SKS melebihi batas 24.`
- `Ditolak: mata kuliah sudah diambil di semester ini.` (galat kode 23000 pada primary key ganda)
- `Dosen tidak dapat dihapus karena masih mengampu mata kuliah.`
- `Mata kuliah tidak dapat dihapus karena sudah digunakan dalam KRS.`

Penghapusan data selalu didahului konfirmasi pengguna.

## Keamanan

- Semua query memakai prepared statement PDO dengan emulasi dimatikan, tanpa penggabungan string dari masukan pengguna.
- Keluaran di-escape dengan `htmlspecialchars` (fungsi `e()`) untuk mencegah XSS.
- Kata sandi disimpan sebagai hash (`password_hash`) dan diverifikasi dengan `password_verify`. ID sesi diperbarui saat login (`session_regenerate_id`).
- Semua halaman dilindungi `auth.php`, sehingga pengguna yang belum login diarahkan ke halaman login.
- `config.php` yang berisi kredensial tidak ikut ter-commit.

## Keterbatasan

- Penghapusan data KRS, transkrip akademik, dan pencetakan KRS belum tersedia.
- Belum ada fitur pencarian dan paginasi pada daftar data.
- Belum ada perlindungan CSRF dan hak akses khusus bagi dosen untuk input nilai.
- `buat_admin.php` harus dihapus setelah akun admin pertama dibuat.

## Anggota Kelompok

Kelompok 2 (Kasus 2: SiAkad) — Kelas 2025B

| Nama | NIM | Tanggung jawab | Soal |
| --- | --- | --- | --- |
| Muhammad Richard Esa Ramadhan | 25091397058 | Master data (CRUD mahasiswa, dosen, mata kuliah), login, aturan hapus | 2b, 2d |
| Avan Abdilah | 25091397049 | KRS, input nilai, profil mahasiswa, daftar peserta mata kuliah | 2e, 2f, 2i |
| Achmad Mohammad Rivaldi | 25091397061 | Dashboard, statistik mata kuliah, tampilan, penyusunan laporan | 2a, 2c, 2g, 2h, 2j |

Riwayat commit tiap anggota dapat dilihat di repositori GitHub.
