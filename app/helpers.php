<?php
function base_url(string $path=''): string {
  $cfg = require __DIR__.'/config.php';
  return rtrim($cfg['app']['base_url'],'/') . '/' . ltrim($path,'/');
}

function redirect(string $route): void {
  header("Location: ?r=$route"); exit;
}

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }


function render(string $view, array $data=[]): void {
  extract($data);
  $viewFile = __DIR__ . '/../views/' . $view;
  include __DIR__ . '/../views/layout.php';
}

/* =========================
   Role helpers (UI control)
   ========================= */
function current_role(): string { return $_SESSION['role'] ?? ''; }
function is_superadmin(): bool { return current_role() === 'superadmin'; }
function is_admin(): bool { return current_role() === 'admin'; }

/* =========================
   Auth display helpers
   ========================= */
function is_logged_in(): bool { return !empty($_SESSION['uid']); }
