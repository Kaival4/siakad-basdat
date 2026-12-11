<?php
require_once __DIR__ . '/../db.php';

// Semua query soal. Tanpa subquery, semua input lewat prepared statement.

// Soal 2a
function mhsPerProdi(): array {
  return q("SELECT prodi, COUNT(*) AS jumlah_mahasiswa FROM mahasiswa GROUP BY prodi");
}
// Soal 2b
function mkDanDosen(): array {
  return q("SELECT m.kode_mk, m.nama_mk, m.sks, d.nama_dosen
            FROM matakuliah m INNER JOIN dosen d ON m.nidn = d.nidn
            ORDER BY m.kode_mk");
}
// Soal 2c
function rataNilaiPerMk(): array {
  return q("SELECT m.kode_mk, m.nama_mk, ROUND(AVG(k.nilai_angka), 2) AS rata_rata
            FROM krs k INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
            GROUP BY m.kode_mk, m.nama_mk
            ORDER BY rata_rata DESC");
}
// Soal 2d
function bebanDosen(int $min = 2): array {
  return q("SELECT d.nidn, d.nama_dosen, COUNT(m.kode_mk) AS jumlah_mk
            FROM dosen d INNER JOIN matakuliah m ON d.nidn = m.nidn
            GROUP BY d.nidn, d.nama_dosen
            HAVING COUNT(m.kode_mk) >= ?", [$min]);
}
// Soal 2e
function totalSksPerSemester(string $nim): array {
  return q("SELECT k.semester, SUM(m.sks) AS total_sks
            FROM krs k INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
            WHERE k.nim = ? GROUP BY k.semester ORDER BY k.semester", [$nim]);
}
// Soal 2f
function pesertaMk(string $kodeMk, ?int $angkatan = null): array {
  $sql = "SELECT s.nim, s.nama, k.nilai_angka
          FROM krs k INNER JOIN mahasiswa s ON k.nim = s.nim
          WHERE k.kode_mk = ?";
  $p = [$kodeMk];
  if ($angkatan) { $sql .= " AND s.angkatan = ?"; $p[] = $angkatan; }
  return q($sql . " ORDER BY k.nilai_angka IS NULL, k.nilai_angka DESC, s.nim", $p);
}
// Soal 2g + 2h + 2j (syarat semester di ON agar MK tanpa peserta tetap muncul)
function statistikMk(string $semester, float $batas = 55): array {
  return q("SELECT m.kode_mk, m.nama_mk,
                   COUNT(k.nim) AS jumlah_peserta,
                   MAX(k.nilai_angka) AS nilai_tertinggi,
                   MIN(k.nilai_angka) AS nilai_terendah,
                   COALESCE(SUM(k.nilai_angka < ?), 0) AS jumlah_tidak_lulus
            FROM matakuliah m
            LEFT JOIN krs k ON m.kode_mk = k.kode_mk AND k.semester = ?
            GROUP BY m.kode_mk, m.nama_mk
            ORDER BY m.kode_mk", [$batas, $semester]);
}
// Soal 2i (nilai NULL tidak ikut dihitung)
function rataTertimbang(string $nim, string $semester): ?array {
  $r = q("SELECT ROUND(SUM(k.nilai_angka * m.sks) / SUM(m.sks), 2) AS rata_tertimbang, SUM(m.sks) AS total_sks
          FROM krs k INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
          WHERE k.nim = ? AND k.semester = ? AND k.nilai_angka IS NOT NULL", [$nim, $semester]);
  return $r[0] ?? null;
}
function daftarKrs(string $nim, string $semester): array {
  return q("SELECT k.kode_mk, m.nama_mk, m.sks, k.nilai_angka
            FROM krs k INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
            WHERE k.nim = ? AND k.semester = ? ORDER BY k.kode_mk", [$nim, $semester]);
}
function daftarSemester(): array {
  return q("SELECT DISTINCT semester FROM krs ORDER BY semester DESC");
}
function mahasiswaByNim(string $nim): ?array {
  return q("SELECT * FROM mahasiswa WHERE nim = ?", [$nim])[0] ?? null;
}
function semuaMahasiswa(): array { return q("SELECT * FROM mahasiswa ORDER BY nim"); }

// Isi KRS: tolak duplikat & batas SKS, dalam satu transaksi
function tambahKrs(string $nim, string $kodeMk, string $semester): string {
  $pdo = db(); $batas = config()['BATAS_SKS'];
  try {
    $pdo->beginTransaction();
    $tot = q("SELECT COALESCE(SUM(m.sks),0) AS t FROM krs k INNER JOIN matakuliah m ON k.kode_mk=m.kode_mk
              WHERE k.nim=? AND k.semester=?", [$nim, $semester])[0]['t'];
    $sks = q("SELECT sks FROM matakuliah WHERE kode_mk=?", [$kodeMk])[0]['sks'] ?? null;
    if ($sks === null) { $pdo->rollBack(); return "Mata kuliah tidak ditemukan."; }
    if ($tot + $sks > $batas) { $pdo->rollBack(); return "Ditolak: total SKS melebihi batas $batas."; }
    q("INSERT INTO krs (nim, kode_mk, semester, nilai_angka) VALUES (?,?,?,NULL)", [$nim, $kodeMk, $semester]);
    $pdo->commit();
    return "OK";
  } catch (PDOException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    return $ex->getCode() === '23000' ? "Ditolak: mata kuliah sudah diambil di semester ini." : "Terjadi kesalahan basis data.";
  }
}
function ubahNilai(string $nim, string $kodeMk, string $semester, ?float $nilai): void {
  q("UPDATE krs SET nilai_angka = ? WHERE nim = ? AND kode_mk = ? AND semester = ?", [$nilai, $nim, $kodeMk, $semester]);
}

// Soal 2e (versi daftar): mahasiswa dengan total SKS > batas pada satu semester
function mhsSksLebihDari(string $semester, int $min = 8): array {
  return q("SELECT s.nim, s.nama, SUM(m.sks) AS total_sks
            FROM mahasiswa s
            INNER JOIN krs k ON s.nim = k.nim
            INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
            WHERE k.semester = ?
            GROUP BY s.nim, s.nama
            HAVING SUM(m.sks) > ?", [$semester, $min]);
}
// Soal 2i (versi daftar): rata-rata tertimbang semua semester, minimal 80
function mhsRataTertimbangMin(float $min = 80): array {
  return q("SELECT s.nim, s.nama, ROUND(SUM(k.nilai_angka * m.sks) / SUM(m.sks), 2) AS rata_tertimbang
            FROM mahasiswa s
            INNER JOIN krs k ON s.nim = k.nim
            INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
            WHERE k.nilai_angka IS NOT NULL
            GROUP BY s.nim, s.nama
            HAVING SUM(k.nilai_angka * m.sks) / SUM(m.sks) >= ?", [$min]);
}
// Soal 2j (versi daftar): MK dengan minimal 2 mahasiswa tidak lulus
function mkTidakLulus(float $batas = 55, int $minMhs = 2): array {
  return q("SELECT m.nama_mk, COUNT(k.nim) AS jumlah_tidak_lulus
            FROM matakuliah m INNER JOIN krs k ON m.kode_mk = k.kode_mk
            WHERE k.nilai_angka < ?
            GROUP BY m.kode_mk, m.nama_mk
            HAVING COUNT(k.nim) >= ?", [$batas, $minMhs]);
}

// ==========================================
// CRUD MAHASISWA - BAGIAN A
// ==========================================

// Menambahkan mahasiswa
function tambahMahasiswa(
  string $nim,
  string $nama,
  string $prodi,
  int $angkatan
): void {
  q(
    "INSERT INTO mahasiswa (nim, nama, prodi, angkatan)
     VALUES (?, ?, ?, ?)",
    [$nim, $nama, $prodi, $angkatan]
  );
}

// Mengubah mahasiswa
function ubahMahasiswa(
  string $nim,
  string $nama,
  string $prodi,
  int $angkatan
): void {
  q(
    "UPDATE mahasiswa
     SET nama = ?, prodi = ?, angkatan = ?
     WHERE nim = ?",
    [$nama, $prodi, $angkatan, $nim]
  );
}

// Menghapus mahasiswa
function hapusMahasiswa(string $nim): void {
  q(
    "DELETE FROM mahasiswa WHERE nim = ?",
    [$nim]
  );
}

// ==========================================
// CRUD DOSEN - BAGIAN A
// ==========================================

// Mengambil seluruh data dosen
function semuaDosen(): array {
  return q("SELECT * FROM dosen ORDER BY nidn");
}

// Mengambil satu dosen berdasarkan NIDN
function dosenByNidn(string $nidn): ?array {
  return q(
    "SELECT * FROM dosen WHERE nidn = ?",
    [$nidn]
  )[0] ?? null;
}

// Menambahkan dosen
function tambahDosen(
  string $nidn,
  string $namaDosen,
  ?string $email
): void {
  q(
    "INSERT INTO dosen (nidn, nama_dosen, email)
     VALUES (?, ?, ?)",
    [$nidn, $namaDosen, $email]
  );
}

// Mengubah data dosen
function ubahDosen(
  string $nidn,
  string $namaDosen,
  ?string $email
): void {
  q(
    "UPDATE dosen
     SET nama_dosen = ?, email = ?
     WHERE nidn = ?",
    [$namaDosen, $email, $nidn]
  );
}

// Menghapus dosen hanya jika tidak mengampu MK
function hapusDosen(string $nidn): void {
  $cek = q(
    "SELECT COUNT(*) AS jumlah
     FROM matakuliah
     WHERE nidn = ?",
    [$nidn]
  );

  if ((int)$cek[0]['jumlah'] > 0) {
    throw new RuntimeException(
      "Dosen tidak dapat dihapus karena masih mengampu mata kuliah."
    );
  }

  q(
    "DELETE FROM dosen WHERE nidn = ?",
    [$nidn]
  );
}

// ==========================================
// CRUD MATA KULIAH - BAGIAN A
// ==========================================

// Mengambil seluruh data mata kuliah beserta dosen
function semuaMatakuliah(): array {
  return q(
    "SELECT m.*, d.nama_dosen
     FROM matakuliah m
     LEFT JOIN dosen d ON m.nidn = d.nidn
     ORDER BY m.kode_mk"
  );
}

// Mengambil satu mata kuliah berdasarkan kode MK
function matakuliahByKode(string $kodeMk): ?array {
  return q(
    "SELECT * FROM matakuliah WHERE kode_mk = ?",
    [$kodeMk]
  )[0] ?? null;
}

// Menambahkan mata kuliah
function tambahMatakuliah(
  string $kodeMk,
  string $namaMk,
  int $sks,
  string $nidn
): void {
  q(
    "INSERT INTO matakuliah (kode_mk, nama_mk, sks, nidn)
     VALUES (?, ?, ?, ?)",
    [$kodeMk, $namaMk, $sks, $nidn]
  );
}

// Mengubah data mata kuliah
function ubahMatakuliah(
  string $kodeMk,
  string $namaMk,
  int $sks,
  string $nidn
): void {
  q(
    "UPDATE matakuliah
     SET nama_mk = ?, sks = ?, nidn = ?
     WHERE kode_mk = ?",
    [$namaMk, $sks, $nidn, $kodeMk]
  );
}

// Menghapus mata kuliah hanya jika belum digunakan di KRS
function hapusMatakuliah(string $kodeMk): void {
  $cek = q(
    "SELECT COUNT(*) AS jumlah
     FROM krs
     WHERE kode_mk = ?",
    [$kodeMk]
  );

  if ((int)$cek[0]['jumlah'] > 0) {
    throw new RuntimeException(
      "Mata kuliah tidak dapat dihapus karena sudah digunakan dalam KRS."
    );
  }

  q(
    "DELETE FROM matakuliah WHERE kode_mk = ?",
    [$kodeMk]
  );
}
