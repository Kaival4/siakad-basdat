<?php
require_once __DIR__.'/../app/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $u=trim($_POST['username']??''); $p=$_POST['password']??'';
 if ($u==='' || strlen($p)<8) $msg='Username wajib diisi dan password minimal 8 karakter.';
 else { try {
  $s=db()->prepare('INSERT INTO users(username,password_hash,role) VALUES(?,?,?)');
  $s->execute([$u,password_hash($p,PASSWORD_DEFAULT),'admin']);
  $msg='Admin dibuat. Hapus setup_admin.php setelah selesai.';
 } catch(Throwable $e) { $msg='Gagal: '.$e->getMessage(); } }
}
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Setup Admin</title><body style="font:16px Arial;max-width:420px;margin:50px auto">
<h2>Buat akun admin</h2><p><?=htmlspecialchars($msg,ENT_QUOTES,'UTF-8')?></p>
<form method="post"><p>Username<br><input name="username" required></p><p>Password (min. 8 karakter)<br><input type="password" name="password" minlength="8" required></p><button>Buat Admin</button></form>
<p>Hapus file ini setelah akun dibuat.</p></body></html>