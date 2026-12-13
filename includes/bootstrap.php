<?php
ini_set('session.use_strict_mode', '1');
if (session_status() !== PHP_SESSION_ACTIVE) { session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']); session_start(); }
require_once __DIR__.'/../config/database.php';
function e($x): string { return htmlspecialchars((string)$x, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function go(string $url): never { header('Location: '.$url); exit; }
function user(): ?array {
    if (empty($_SESSION['user']['id'])) return null;
    static $checked = false;
    if (!$checked) {
        $checked = true;
        $q = db()->prepare('SELECT id, full_name, role, status FROM users WHERE id = ? LIMIT 1');
        $q->execute([(int)$_SESSION['user']['id']]);
        $u = $q->fetch();
        if (!$u || $u['status'] !== 'active') {
            unset($_SESSION['user']);
            return null;
        }
        $_SESSION['user'] = ['id'=>(int)$u['id'], 'name'=>$u['full_name'], 'role'=>$u['role']];
    }
    return $_SESSION['user'] ?? null;
}
function login_required(): void { if (!user()) go('login.php'); }
function allow(array $roles): void { login_required(); if (!in_array(user()['role'],$roles,true)) { http_response_code(403); exit('Access denied. <a href="dashboard.php">Back</a>'); } }
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function check_token(): void { if (!hash_equals(token(), (string)($_POST['csrf'] ?? ''))) { http_response_code(419); exit('Invalid request token. Reload and try again.'); } }
function flash(string $msg): void { $_SESSION['flash']=$msg; }
function take_flash(): string { $v=$_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $v; }
function valid_date(string $date): bool { $d=DateTimeImmutable::createFromFormat('!Y-m-d',$date); return $d && $d->format('Y-m-d')===$date; }
