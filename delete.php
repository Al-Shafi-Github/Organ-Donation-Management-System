<?php

require_once __DIR__ . '/app.php';

require_post();
require_user(true);
verify_csrf();
$id = post_int('REGISTRATION_ID', 1, 4294967295);

try {
    $connection = db();
    $connection->execute_query('DELETE FROM registration WHERE REGISTRATION_ID = ? AND is_admin = FALSE', [$id]);
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1451) {
        fail(409, 'This account has dependent records in the database.');
    }

    throw $exception;
}

if ($connection->affected_rows !== 1) {
    fail(404, 'No deletable account was found.');
}
redirect('dashboard.php');
