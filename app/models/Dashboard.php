<?php
require_once __DIR__ . '/../db.php';
// Ringkasan untuk kartu dashboard (bukan soal latihan, query dipisah agar tanpa subquery)
function ringkasan(string $semester): array {
  return [
    'krs'        => q("SELECT COUNT(*) AS n FROM krs WHERE semester = ?", [$semester])[0]['n'],
    'mahasiswa'  => q("SELECT COUNT(*) AS n FROM mahasiswa")[0]['n'],
    'dosen'      => q("SELECT COUNT(*) AS n FROM dosen")[0]['n'],
    'matakuliah' => q("SELECT COUNT(*) AS n FROM matakuliah")[0]['n'],
  ];
}
