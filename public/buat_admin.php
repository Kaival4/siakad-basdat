
<?php
require_once __DIR__ . '/../app/db.php';

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';

try {
    $pdo = db();

    $cek = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $cek->execute([$username]);

    if ($cek->fetch()) {
        $stmt = $pdo->prepare(
            "UPDATE users SET password_hash = ?, role = ? WHERE username = ?"
        );
        $stmt->execute([$password, $role, $username]);

        echo "Password admin berhasil direset!";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO users (username, password_hash, role)
             VALUES (?, ?, ?)"
        );
        $stmt->execute([$username, $password, $role]);

        echo "Akun admin berhasil dibuat!";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
