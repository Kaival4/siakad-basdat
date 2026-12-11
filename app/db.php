
<?php

function config(): array
{
    static $c;

    return $c ??= require __DIR__ . '/../config/config.php';
}

function db(): PDO
{
    static $pdo;

    if (!$pdo) {
        $c = config();

        $pdo = new PDO(
            "mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4",
            $c['db_user'],
            $c['db_pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    return $pdo;
}

function q(string $sql, array $p = []): array
{
    $s = db()->prepare($sql);
    $s->execute($p);

    return $s->fetchAll();
}

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function huruf($n): string
{
    if ($n === null) {
        return '–';
    }

    return $n >= 80 ? 'A' :
        ($n >= 70 ? 'B' :
        ($n >= 55 ? 'C' :
        ($n >= 40 ? 'D' : 'E')));
}
