<?php
// Variabel opsional sebelum include: $judul (judul tab)
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$cur = basename($_SERVER['SCRIPT_NAME']);
$menu = [
  'index.php'     => ['Dashboard',     'M3 11l9-8 9 8M5 10v10h5v-6h4v6h5V10'],
  'master.php'    => ['Master Data',   'M4 5a2 2 0 012-2h12v16H6a2 2 0 00-2 2zM4 19a2 2 0 012-2h12'],
  'mahasiswa.php' => ['KRS & Nilai',   'M9 4h6v3H9zM7 5H5v16h14V5h-2M9 12h6M9 16h6'],
  'statistik.php' => ['Statistik MK',  'M4 20V10M10 20V4M16 20v-7M22 20H2'],
];
$judul = $judul ?? ($menu[$cur][0] ?? 'SiAkad');
$semAktif = function_exists('config') ? config()['SEMESTER_AKTIF'] : '';
$userNama = $_SESSION['username'] ?? 'Admin';
?><!doctype html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($judul)?> - SiAkad</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head><body>
<div class="kerangka">
<aside class="samping">
  <a class="merek" href="index.php"><span class="merek-tanda">S</span><span class="merek-nama">SiAkad<small>Sistem Informasi Akademik</small></span></a>
  <nav class="menu">
  <?php foreach ($menu as $file => [$label, $ikon]): ?>
    <a href="<?=$file?>" class="<?=$cur===$file?'aktif':''?>"><svg viewBox="0 0 24 24"><path d="<?=$ikon?>"/></svg><?=e($label)?></a>
  <?php endforeach; ?>
  </nav>
  <div class="samping-kaki">Basis Data Lanjut<br>Ganjil 2026/2027</div>
</aside>
<div class="utama">
<header class="atas">
  <span class="atas-semester">Semester aktif: <b><?=e($semAktif)?></b></span>
  <span class="pengguna"><span class="avatar"><?=e(strtoupper(substr($userNama, 0, 2)))?></span>Halo, <?=e($userNama)?> <a href="logout.php">Keluar</a></span>
</header>
<main class="isi">
