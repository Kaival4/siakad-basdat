
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SiAkad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary px-3">
    <span class="navbar-brand">SiAkad</span>

    <div class="d-flex align-items-center gap-3">
        <span class="text-white">
            Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
        </span>

        <a href="logout.php" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 bg-light min-vh-100 pt-3">
            <div class="nav flex-column">
                <a class="nav-link" href="index.php">Dashboard</a>
                <a class="nav-link" href="master.php">Master Data</a>
                <a class="nav-link" href="mahasiswa.php">KRS & Nilai</a>
                <a class="nav-link" href="statistik.php">Statistik MK</a>
            </div>
        </div>

        <div class="col-md-10 p-4">

