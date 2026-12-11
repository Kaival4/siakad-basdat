<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0E3B2C">
  <title>Berhasil Keluar | SiAkad</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="halaman-auth">
  <main class="auth-shell auth-shell-logout">
    <section class="auth-brand">
      <div class="merek-tanda auth-logo">S</div>
      <div class="auth-brand-copy"><span class="eyebrow">SISTEM INFORMASI AKADEMIK</span><h1>SiAkad</h1><p>Informasi akademik lebih tertata, akses lebih mudah.</p></div>
      <div class="auth-brand-foot">Basis Data Lanjut <span>•</span> 2026/2027</div>
    </section>
    <section class="auth-main">
      <div class="auth-card logout-card">
        <div class="logout-check">✓</div>
        <span class="auth-kicker">SESI BERAKHIR</span>
        <h2>Berhasil keluar</h2>
        <p class="auth-desc">Kamu sudah keluar dari SiAkad dengan aman. Terima kasih sudah menggunakan sistem ini.</p>
        <a class="auth-submit auth-link-submit" href="login.php">Kembali ke halaman login <span aria-hidden="true">→</span></a>
      </div>
      <footer class="auth-copyright">© 2026 SiAkad · Sistem Informasi Akademik</footer>
    </section>
  </main>
</body>
</html>
