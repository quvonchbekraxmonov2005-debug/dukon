<?php
// Har bir sahifa shu faylni ulaydi: sessiya, baza va yordamchi funksiyalar.
require __DIR__ . '/../config.php';

session_set_cookie_params(['path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

/** Bazaga bitta ulanish (PDO). */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false, // haqiqiy prepared statement
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            exit("Ma'lumotlar bazasiga ulanib bo'lmadi. MySQL ishga tushganini, "
                . "database.sql import qilinganini va config.php sozlamalarini tekshiring.");
        }
    }
    return $pdo;
}

/** SQL so'rovni prepared statement bilan bajarish (SQL injectiondan himoya). */
function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

/** HTML ga chiqarishdan oldin zararsizlantirish (XSS dan himoya). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** $_POST dan matn olish: massiv yuborilsa bo'sh qator qaytadi. */
function post(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

/** Parol kabi qiymatlar: bo'shliqlar olib tashlanmaydi. */
function raw(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? $v : '';
}

function get(string $key): string
{
    $v = $_GET[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

function money($sum): string
{
    return number_format((float) $sum, 0, '.', ' ') . " so'm";
}

/* ---------- CSRF himoyasi ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/* ---------- JSON javoblar (AJAX uchun) ---------- */
function json_out(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(string $message, array $errors = [], int $code = 422): void
{
    json_out(['ok' => false, 'message' => $message, 'errors' => $errors], $code);
}

/** Ma'lumotni o'zgartiruvchi so'rovlar faqat POST va to'g'ri token bilan. */
function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        fail("Faqat POST so'rovi qabul qilinadi.", [], 405);
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? post('csrf');
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        fail("Sessiya eskirgan. Sahifani yangilang.", [], 403);
    }
}

require __DIR__ . '/validate.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/shop.php';
