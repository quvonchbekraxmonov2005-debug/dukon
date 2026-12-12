<?php
// Sessiya va kuki orqali foydalanuvchini boshqarish.

const REMEMBER_COOKIE = 'td_remember';
const REMEMBER_DAYS = 30;

function current_user(): ?array
{
    static $user = false;
    if ($user !== false) return $user;

    $id = $_SESSION['user_id'] ?? null;
    if ($id === null) $id = login_from_cookie();

    $user = null;
    if ($id !== null) {
        $user = q('SELECT id, full_name, username, email, phone, role FROM users WHERE id = ?', [$id])->fetch() ?: null;
        if ($user === null) unset($_SESSION['user_id']); // foydalanuvchi o'chirilgan
    }
    return $user;
}

function is_admin(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'admin';
}

function login_user(int $id, bool $remember): void
{
    session_regenerate_id(true); // session fixation dan himoya
    $_SESSION['user_id'] = $id;
    unset($_SESSION['csrf']);
    if ($remember) set_remember_cookie($id);
}

function set_remember_cookie(int $userId): void
{
    $selector = bin2hex(random_bytes(12));
    $validator = bin2hex(random_bytes(32));
    $expires = time() + REMEMBER_DAYS * 86400;
    q('INSERT INTO remember_tokens (user_id, selector, token_hash, expires_at) VALUES (?, ?, ?, ?)',
        [$userId, $selector, hash('sha256', $validator), date('Y-m-d H:i:s', $expires)]);
    setcookie(REMEMBER_COOKIE, "$selector:$validator",
        ['expires' => $expires, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
}

/** "Meni eslab qol" kukisi orqali avtomatik kirish. */
function login_from_cookie(): ?int
{
    $cookie = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (!is_string($cookie) || strpos($cookie, ':') === false) return null;
    [$selector, $validator] = explode(':', $cookie, 2);

    $row = q('SELECT * FROM remember_tokens WHERE selector = ? AND expires_at > ?',
        [$selector, date('Y-m-d H:i:s')])->fetch();
    if (!$row || !hash_equals($row['token_hash'], hash('sha256', $validator))) return null;

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $row['user_id'];
    return (int) $row['user_id'];
}

function logout_user(): void
{
    $cookie = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (is_string($cookie) && $cookie !== '') {
        q('DELETE FROM remember_tokens WHERE selector = ?', [explode(':', $cookie)[0]]);
    }
    setcookie(REMEMBER_COOKIE, '', ['expires' => time() - 3600, 'path' => '/']);
    $_SESSION = [];
    session_destroy();
}
