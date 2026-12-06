# SiAkad (Kasus 2, Basis Data Lanjut)
## Cara menjalankan
1. Install XAMPP, start Apache + MySQL.
2. Impor `database/01_schema_dan_data.sql` lalu `database/02_tambahan.sql` (phpMyAdmin atau `mysql -u root < file.sql`).
3. Salin `config/config.example.php` menjadi `config/config.php`, sesuaikan kredensial.
4. Jalankan: `php -S localhost:8000 -t public` lalu buka http://localhost:8000/index.php
## Pembagian
- A: master data (CRUD mhs/dosen/MK), login, 2b, 2d
- B: KRS, nilai, profil (2e, 2f, 2i)
- C: dashboard & statistik (2a, 2c, 2g, 2h, 2j)
Semua query ada di `app/models/Akademik.php` dengan komentar kode soal.
