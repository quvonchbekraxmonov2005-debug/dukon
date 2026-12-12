<?php
require __DIR__ . '/includes/init.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals(csrf_token(), post('csrf'))) {
    logout_user();
}
header('Location: index.php');
