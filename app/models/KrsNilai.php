<?php
function daftar_krs(string $semester): array {
 $s=db()->prepare("SELECT k.nim,m.nama,k.kode_mk,mk.nama_mk,mk.sks,k.semester,k.nilai_angka FROM krs k JOIN mahasiswa m ON m.nim=k.nim JOIN matakuliah mk ON mk.kode_mk=k.kode_mk WHERE k.semester=? ORDER BY m.nama,mk.nama_mk");
 $s->execute([$semester]); return $s->fetchAll(PDO::FETCH_ASSOC);
}
function total_sks_mahasiswa(string $semester): array {
 $s=db()->prepare("SELECT m.nim,m.nama,COALESCE(SUM(mk.sks),0) total_sks FROM mahasiswa m LEFT JOIN krs k ON k.nim=m.nim AND k.semester=? LEFT JOIN matakuliah mk ON mk.kode_mk=k.kode_mk GROUP BY m.nim,m.nama ORDER BY m.nama");
 $s->execute([$semester]); return $s->fetchAll(PDO::FETCH_ASSOC);
}
function peserta_per_mk(string $semester): array {
 $s=db()->prepare("SELECT mk.kode_mk,mk.nama_mk,COUNT(k.nim) jumlah_peserta FROM matakuliah mk LEFT JOIN krs k ON k.kode_mk=mk.kode_mk AND k.semester=? GROUP BY mk.kode_mk,mk.nama_mk ORDER BY mk.kode_mk");
 $s->execute([$semester]); return $s->fetchAll(PDO::FETCH_ASSOC);
}
function rata_rata_tertimbang(string $semester): array {
 $s=db()->prepare("SELECT m.nim,m.nama,ROUND(SUM(k.nilai_angka*mk.sks)/NULLIF(SUM(CASE WHEN k.nilai_angka IS NOT NULL THEN mk.sks ELSE 0 END),0),2) rata_tertimbang FROM mahasiswa m LEFT JOIN krs k ON k.nim=m.nim AND k.semester=? LEFT JOIN matakuliah mk ON mk.kode_mk=k.kode_mk GROUP BY m.nim,m.nama ORDER BY m.nama");
 $s->execute([$semester]); return $s->fetchAll(PDO::FETCH_ASSOC);
}
