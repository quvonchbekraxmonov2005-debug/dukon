<?php
// Server tomonidagi validatsiya. Har bir funksiya xato matnini yoki null qaytaradi.

function v_name(string $v): ?string
{
    if ($v === '') return "Ismni kiriting.";
    if (!preg_match("/^[\p{L} .'‘’ʻʼ`-]{2,80}$/u", $v)) return "Ism 2-80 ta harfdan iborat bo'lsin.";
    return null;
}

function v_phone(string $v): ?string
{
    $digits = preg_replace('/\D/', '', $v);
    if (!preg_match('/^998\d{9}$/', $digits)) return "Telefon +998 XX XXX XX XX ko'rinishida bo'lsin.";
    return null;
}

function v_username(string $v): ?string
{
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $v)) return "Login 3-30 ta lotin harfi, raqam yoki _ dan iborat bo'lsin.";
    return null;
}

function v_email(string $v): ?string
{
    if (mb_strlen($v) > 120 || !filter_var($v, FILTER_VALIDATE_EMAIL)) return "Email noto'g'ri kiritilgan.";
    return null;
}

function v_password(string $v): ?string
{
    // bcrypt 72 baytdan uzun parolni kesib tashlaydi
    if (strlen($v) < 8 || strlen($v) > 72) return "Parol 8-72 belgi bo'lsin.";
    if (!preg_match('/[A-Za-z]/', $v) || !preg_match('/\d/', $v)) return "Parolda harf va raqam bo'lsin.";
    return null;
}

/** Xatolar ro'yxatidan bo'sh (null) qiymatlarni olib tashlaydi. */
function errors_only(array $checks): array
{
    return array_filter($checks, function ($x) { return $x !== null; });
}
