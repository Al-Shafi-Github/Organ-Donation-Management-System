<?php

require_once __DIR__ . '/app.php';

require_post();
verify_csrf();

$firstName = post_text('FIRST_NAME', 100);
$lastName = post_text('LAST_NAME', 100);
$birthDate = post_string('dateofbirth');
$birthday = DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);
$today = new DateTimeImmutable('today');
if (!$birthday || $birthday->format('Y-m-d') !== $birthDate || $birthday > $today) {
    fail(422, 'Enter a valid date of birth.');
}
$age = $birthday->diff($today)->y;
if ($age > 150) {
    fail(422, 'Enter a valid date of birth.');
}

$bloodGroup = post_option('BLOOD_GROUPr', BLOOD_GROUPS);
$gender = post_option('Gender', ['Male', 'Female', 'Other']);
$email = post_text('EMAIL', 254);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fail(422, 'Enter a valid email address.');
}

$password = post_string('PASS_WORD');
if (strlen($password) < 12 || strlen($password) > 72 || $password !== post_string('confirm_password')) {
    fail(422, 'Use matching passwords between 12 and 72 bytes.');
}

$phone = post_text('phoneR', 32);
$address = post_text('ADD_RESSr', 255);
$postalCode = post_text('ZIP_CODE', 20);

try {
    db()->execute_query(
        'INSERT INTO registration (FIRST_NAME, LAST_NAME, AGE, BLOOD_GROUPr, Gender, EMAIL, PASS_WORD_HASH, phoneR, ADD_RESSr, ZIP_CODE)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$firstName, $lastName, $age, $bloodGroup, $gender, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $address, $postalCode]
    );
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1062) {
        fail(409, 'This email is already registered.');
    }

    throw $exception;
}

redirect('login.php?registered');
