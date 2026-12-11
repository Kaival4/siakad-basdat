<?php
require_once __DIR__.'/../app/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $s=db()->prepare('SELECT id,username,password_hash,role FROM users WHERE username=? LIMIT 1');
 $s->execute([trim($_POST['username']??'')]); $u=$s->fetch(PDO::FETCH_ASSOC);
 if ($u && password_verify($_POST['password']??'', $u['password_hash'])) {
  session_regenerate_id(true); $_SESSION['user_id']=(int)$u['id'];
  $_SESSION['username']=$u['username']; $_SESSION['role']=$u['role'];
  header('Location: index.php'); exit;
 } $err='Username atau password salah.';
}
?><!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login SiAkad</title>
<body style="font:16px Arial;max-width:400px;margin:60px auto;padding:24px;background:#f1f4ef"><h2>Login SiAkad</h2>
<p style="color:#b3261e"><?=htmlspecialchars($err,ENT_QUOTES,'UTF-8')?></p><form method="post">
<p>Username<br><input name="username" required></p><p>Password<br><input type="password" name="password" required></p><button>Masuk</button></form></body></html>