
<?php
require_once __DIR__ . '/../app/db.php';

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';

try {
    q(
        "INSERT INTO users (username, password_hash, role)
         VALUES (?, ?, ?)",
        [$username, $password, $role]
    );

    echo "Akun admin berhasil dibuat!";
} catch (PDOException $e) {
    echo "Gagal membuat akun: " . $e->getMessage();
}
