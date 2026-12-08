<?php

declare(strict_types=1);

const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
const REQUEST_ORGANS = ['Heart', 'Kidneys', 'Liver', 'Lungs', 'Pancreas', 'Intestines', 'Eye', 'Heart valves'];
const RECORD_ORGANS = ['Kidney', 'Liver', 'Lungs', 'Pancreas', 'Intestines', 'Eye', 'Heart Valves'];

ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(static function (Throwable $exception): void {
    error_log(get_class($exception) . ' in ' . $exception->getFile() . ':' . $exception->getLine() . ' (code ' . $exception->getCode() . ')');
    http_response_code(500);
    echo 'The application encountered an error.';
});

function db(): mysqli
{
    static $connection;
    if ($connection === null) {
        $user = getenv('ORGANDONATION_DB_USER');
        $password = getenv('ORGANDONATION_DB_PASSWORD');
        if ($user === false || $user === '' || $password === false || $password === '') {
            throw new RuntimeException('Database credentials are required.');
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $connection = new mysqli(
            getenv('ORGANDONATION_DB_HOST') ?: '127.0.0.1',
            $user,
            $password,
            getenv('ORGANDONATION_DB_NAME') ?: 'organdb',
            (int) (getenv('ORGANDONATION_DB_PORT') ?: 3306)
        );
        $connection->set_charset('utf8mb4');
    }

    return $connection;
}

function escape(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function fail(int $status, string $message): never
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=UTF-8');
    exit($message);
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function require_post(): void
{
    if (!is_post()) {
        header('Allow: POST');
        fail(405, 'This action requires a POST request.');
    }
}

function post_string(string $key): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value) || !preg_match('//u', $value) || str_contains($value, "\0")) {
        fail(422, 'Check the form values and try again.');
    }

    return $value;
}

function post_text(string $key, int $max, bool $required = true): string
{
    $value = trim(post_string($key));
    if (strlen($value) > $max || ($required && $value === '')) {
        fail(422, 'Check the required fields and their lengths.');
    }

    return $value;
}

function post_option(string $key, array $options): string
{
    $value = post_string($key);
    if (!in_array($value, $options, true)) {
        fail(422, 'Select a valid option for ' . $key . '.');
    }

    return $value;
}

function post_int(string $key, int $min, int $max): int
{
    $input = trim(post_string($key));
    $value = (int) $input;
    if (!ctype_digit($input) || $value < $min || $value > $max) {
        fail(422, 'Enter a valid number for ' . $key . '.');
    }

    return $value;
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'path' => '/',
        'secure' => in_array(strtolower($_SERVER['HTTPS'] ?? ''), ['on', '1'], true),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    if (!session_start()) {
        throw new RuntimeException('Unable to start the session.');
    }
}

function csrf_field(): string
{
    start_session();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . escape($_SESSION['csrf']) . '">';
}

function verify_csrf(): void
{
    start_session();
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        fail(403, 'Refresh the form and try again.');
    }
}

function require_user(bool $admin = false): array
{
    start_session();
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }

    $user = db()->execute_query(
        'SELECT REGISTRATION_ID, AGE, BLOOD_GROUPr, Gender, is_admin FROM registration WHERE REGISTRATION_ID = ?',
        [$_SESSION['user_id']]
    )->fetch_assoc();
    if ($user === null) {
        $_SESSION = [];
        redirect('login.php');
    }
    if ($admin && !(int) $user['is_admin']) {
        fail(403, 'Administrator access is required.');
    }

    return $user;
}
