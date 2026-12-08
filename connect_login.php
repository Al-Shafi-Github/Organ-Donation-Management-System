<?php

require_once __DIR__ . '/app.php';

require_post();
verify_csrf();

$email = post_text('EMAIL', 254);
$password = post_string('PASS_WORD');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '' || strlen($password) > 72) {
    redirect('login.php?failed');
}

$account = db()->execute_query(
    'SELECT REGISTRATION_ID, PASS_WORD_HASH, is_admin FROM registration WHERE EMAIL = ?',
    [$email]
)->fetch_assoc();
$hash = $account['PASS_WORD_HASH'] ?? null;
$valid = password_verify($password, $hash ?? '$2y$12$C3nyoDYElFmq.xqiUjjM1.8BNogXiF0fc78jmSqCufaoekPrF8xAS');
if ($hash === null || !$valid) {
    redirect('login.php?failed');
}

if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
    db()->execute_query(
        'UPDATE registration SET PASS_WORD_HASH = ? WHERE REGISTRATION_ID = ? AND BINARY PASS_WORD_HASH = ?',
        [password_hash($password, PASSWORD_DEFAULT), $account['REGISTRATION_ID'], $hash]
    );
}

if (!session_regenerate_id(true)) {
    throw new RuntimeException('Unable to renew the session.');
}
$_SESSION = ['user_id' => (int) $account['REGISTRATION_ID']];
redirect((int) $account['is_admin'] ? 'dashboard.php' : 'logged_in.php');
