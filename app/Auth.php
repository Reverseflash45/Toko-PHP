<?php
class Auth {
public static function login(string $username, string $password): bool {
$pdo = Database::conn();
$st = $pdo->prepare("SELECT u.iduser, u.password, r.nama_role AS role
                        FROM user u JOIN role r ON r.idrole=u.idrole
                        WHERE u.username=? LIMIT 1");
$st->execute([$username]);
$u = $st->fetch();
if (!$u) return false;

if ($password !== $u['password']) return false;
$_SESSION['uid'] = (int)$u['iduser'];
$_SESSION['role'] = $u['role'];
return true;
}

public static function logout(): void { session_destroy(); }

public static function requireLogin(): void {
if (empty($_SESSION['uid'])) { header("Location: ?r=login"); exit; }
}

public static function requireRole(array $roles): void {
self::requireLogin();
if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
    http_response_code(403); echo "Forbidden"; exit;
}
}
}
