<?php
require_once __DIR__ . '/../auth.php';
$halamanAktif = basename($_SERVER['PHP_SELF']);
$semesterAktif = config()['SEMESTER_AKTIF'] ?? '—';
$namaPengguna = $_SESSION['username'] ?? 'Admin Prodi';
$inisial = strtoupper(substr($namaPengguna, 0, 1));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0E3B2C">
  <title>SiAkad | Sistem Informasi Akademik</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="kerangka">
  <aside class="samping">
    <a class="merek" href="index.php">
      <span class="merek-tanda">S</span>
      <span class="merek-nama">SiAkad<small>Sistem Informasi Akademik</small></span>
    </a>
    <nav class="menu" aria-label="Navigasi utama">
      <a class="<?= $halamanAktif === 'index.php' ? 'aktif' : '' ?>" href="index.php">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg>Dashboard
      </a>
      <a class="<?= $halamanAktif === 'master.php' ? 'aktif' : '' ?>" href="master.php">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h5"/></svg>Master Data
      </a>
      <a class="<?= $halamanAktif === 'mahasiswa.php' ? 'aktif' : '' ?>" href="mahasiswa.php">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M8 9h8M8 13h8M8 17h5"/></svg>KRS &amp; Nilai
      </a>
      <a class="<?= $halamanAktif === 'statistik.php' ? 'aktif' : '' ?>" href="statistik.php">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M6 17V9M12 17V3M18 17v-6"/></svg>Statistik MK
      </a>
    </nav>
    <div class="samping-kaki">Basis Data Lanjut<br>Ganjil 2026/2027</div>
  </aside>

  <main class="utama">
    <header class="atas">
      <div class="atas-semester">Semester aktif: <b><?= e($semesterAktif) ?></b></div>
      <div class="pengguna">
        <span class="avatar"><?= e($inisial) ?></span>
        <span class="nama-pengguna"><?= e($namaPengguna) ?></span>
        <a href="logout.php">Keluar</a>
      </div>
    </header>
    <div class="isi">
