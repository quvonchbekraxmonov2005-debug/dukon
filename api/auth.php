<?php
// AJAX: kirish, ro'yxatdan o'tish va login/email bandligini tekshirish.
require __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && get('action') === 'check') {
    $columns = ['username' => 'username', 'email' => 'email']; // oq ro'yxat
    $field = get('field');
    if (!isset($columns[$field])) fail("Noma'lum maydon.");
    $value = get('value');
    $error = $field === 'username' ? v_username($value) : v_email($value);
    if (!$error && q("SELECT 1 FROM users WHERE {$columns[$field]} = ?", [$value])->fetch()) {
        $error = $field === 'username' ? "Bu login band." : "Bu email ro'yxatdan o'tgan.";
    }
    json_out(['ok' => true, 'error' => $error]);
}
require_post();

if (post('action') === 'register') {
    $d = ['full_name' => post('full_name'), 'username' => post('username'),
          'email' => post('email'), 'phone' => post('phone')];
    $pass = raw('password');
    $errors = errors_only([
        'full_name' => v_name($d['full_name']),
        'username'  => v_username($d['username']),
        'email'     => v_email($d['email']),
        'phone'     => v_phone($d['phone']),
        'password'  => v_password($pass),
        'password2' => $pass !== raw('password2') ? "Parollar bir xil emas." : null,
    ]);
    if (!isset($errors['username']) && q('SELECT 1 FROM users WHERE username = ?', [$d['username']])->fetch()) $errors['username'] = "Bu login band.";
    if (!isset($errors['email']) && q('SELECT 1 FROM users WHERE email = ?', [$d['email']])->fetch()) $errors['email'] = "Bu email ro'yxatdan o'tgan.";
    if ($errors) fail("Formani to'g'ri to'ldiring.", $errors);

    q('INSERT INTO users (full_name, username, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)',
        [$d['full_name'], $d['username'], $d['email'], $d['phone'], password_hash($pass, PASSWORD_DEFAULT)]);
    login_user((int) db()->lastInsertId(), false);
    json_out(['ok' => true, 'redirect' => 'profile.php']);
}

if (post('action') === 'login') {
    $login = post('username');
    $pass = raw('password');
    $errors = errors_only([
        'username' => $login === '' ? "Login yoki emailni kiriting." : null,
        'password' => $pass === '' ? "Parolni kiriting." : null,
    ]);
    if ($errors) fail("Formani to'ldiring.", $errors);

    $user = q('SELECT id, username, password_hash, role FROM users WHERE username = ? OR email = ?', [$login, $login])->fetch();
    if (!$user || !password_verify($pass, $user['password_hash'])) {
        usleep(500000); // parolni tanlab topishni sekinlashtirish
        fail("Login yoki parol noto'g'ri.", [], 401);
    }
    login_user((int) $user['id'], post('remember') === '1');
    setcookie('td_login', $user['username'], ['expires' => time() + 30 * 86400, 'path' => '/', 'samesite' => 'Lax']);
    json_out(['ok' => true, 'redirect' => $user['role'] === 'admin' ? 'admin/index.php' : 'index.php']);
}

fail("Noma'lum amal.");
