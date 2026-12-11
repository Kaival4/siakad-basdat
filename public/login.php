<?php
require_once __DIR__ . '/../app/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
$usernameInput = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    try {
        $users = q("SELECT id, username, password_hash, role FROM users WHERE username = ?", [$usernameInput]);
        if ($users && password_verify($password, $users[0]['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $users[0]['id'];
            $_SESSION['username'] = $users[0]['username'];
            $_SESSION['role'] = $users[0]['role'];
            header('Location: index.php'); exit;
        }
        $error = 'Username atau password yang kamu masukkan belum tepat.';
    } catch (PDOException $ex) {
        $error = 'Belum dapat terhubung ke basis data. Pastikan MySQL aktif dan database sudah diimpor.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0E3B2C">
  <title>Masuk | SiAkad</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="halaman-auth">
  <main class="auth-shell">
    <section class="auth-brand">
      <div class="merek-tanda auth-logo">S</div>
      <div class="auth-brand-copy"><span class="eyebrow">SISTEM INFORMASI AKADEMIK</span><h1>SiAkad</h1><p>Kelola informasi akademik dalam satu ruang yang terintegrasi.</p></div>
      <div class="auth-brand-foot">Basis Data Lanjut <span>•</span> 2026/2027</div>
    </section>
    <section class="auth-main">
      <div class="auth-card">
        <div class="auth-mobile-logo"><span class="merek-tanda">S</span><b>SiAkad</b></div>
        <span class="auth-kicker">SELAMAT DATANG</span>
        <h2>Masuk ke akunmu</h2>
        <p class="auth-desc">Silakan masuk untuk melanjutkan ke sistem informasi akademik.</p>
        <?php if ($error): ?><div class="auth-alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="auth-form" autocomplete="on">
          <label for="username">Username</label>
          <input id="username" type="text" name="username" value="<?= e($usernameInput) ?>" placeholder="Masukkan username" autocomplete="username" required autofocus>
          <label for="password">Password</label>
          <input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
          <button type="submit" class="auth-submit">Masuk ke SiAkad <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-note">Akses khusus pengguna terdaftar.</p>
      </div>
      <footer class="auth-copyright">© 2026 SiAkad · Sistem Informasi Akademik</footer>
    </section>
  </main>
</body>
</html>
