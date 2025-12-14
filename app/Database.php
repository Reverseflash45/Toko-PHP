<?php
class Database {
private static ?PDO $pdo = null;

public static function conn(): PDO {
if (self::$pdo) return self::$pdo;
$cfg = require __DIR__ . '/config.php';
$dsn = "mysql:host={$cfg['db']['host']};dbname={$cfg['db']['name']};charset={$cfg['db']['charset']}";
$pdo = new PDO($dsn, $cfg['db']['user'], $cfg['db']['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
self::$pdo = $pdo;
return $pdo;
}
}
