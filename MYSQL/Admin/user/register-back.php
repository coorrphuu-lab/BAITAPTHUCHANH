<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Phương thức không được hỗ trợ.');
}

function redirectRegisterWithError(string $message, array $values): void
{
    $_SESSION['register_error'] = $message;
    $_SESSION['register_old'] = $values;
    header('Location: register.php');
    exit();
}

function getRegisterPostValue(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

$csrfToken = $_POST['csrf_token'] ?? '';
if (!is_string($csrfToken) || !hash_equals($_SESSION['register_csrf_token'] ?? '', $csrfToken)) {
    redirectRegisterWithError('Phiên đăng ký không hợp lệ. Vui lòng thử lại.', []);
}

$fullName = trim(getRegisterPostValue('fullname'));
$username = trim(getRegisterPostValue('username'));
$email = trim(getRegisterPostValue('email'));
$phone = trim(getRegisterPostValue('phone'));
$address = trim(getRegisterPostValue('address'));
$password = getRegisterPostValue('password');
$confirmPassword = getRegisterPostValue('confirmPassword');
$oldValues = [
    'fullname' => $fullName,
    'username' => $username,
    'email' => $email,
    'phone' => $phone,
    'address' => $address,
];
$fullNameLength = function_exists('mb_strlen') ? mb_strlen($fullName, 'UTF-8') : strlen($fullName);
$addressLength = function_exists('mb_strlen') ? mb_strlen($address, 'UTF-8') : strlen($address);

if ($fullName === '' || $fullNameLength > 120) {
    redirectRegisterWithError('Vui lòng nhập họ tên (không quá 120 ký tự).', $oldValues);
}
if (!preg_match('/^[A-Za-z0-9_.-]{4,30}$/', $username)) {
    redirectRegisterWithError('Tên đăng nhập cần từ 4 đến 30 ký tự, chỉ gồm chữ, số, dấu chấm, gạch dưới hoặc gạch ngang.', $oldValues);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    redirectRegisterWithError('Email không hợp lệ.', $oldValues);
}
if (!preg_match('/^[0-9]{9,11}$/', $phone)) {
    redirectRegisterWithError('Số điện thoại cần gồm từ 9 đến 11 chữ số.', $oldValues);
}
if ($address === '' || $addressLength > 255) {
    redirectRegisterWithError('Vui lòng nhập địa chỉ (không quá 255 ký tự).', $oldValues);
}
if (strlen($password) < 8 || strlen($password) > 72) {
    redirectRegisterWithError('Mật khẩu cần dài từ 8 đến 72 byte.', $oldValues);
}
if (!hash_equals($password, $confirmPassword)) {
    redirectRegisterWithError('Mật khẩu nhập lại không khớp.', $oldValues);
}

require_once __DIR__ . '/../model/connect.php';
require_once __DIR__ . '/../model/user-schema.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
ensure_user_table($conn);

$checkStatement = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
$checkStatement->bind_param('ss', $username, $email);
$checkStatement->execute();
$existingAccount = $checkStatement->get_result()->fetch_assoc();
$checkStatement->close();

if ($existingAccount !== null) {
    redirectRegisterWithError('Tên đăng nhập hoặc email đã được sử dụng.', $oldValues);
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$insertStatement = $conn->prepare(
    'INSERT INTO users (full_name, username, email, phone, address, password_hash) VALUES (?, ?, ?, ?, ?, ?)'
);
$insertStatement->bind_param('ssssss', $fullName, $username, $email, $phone, $address, $passwordHash);

try {
    $insertStatement->execute();
} catch (mysqli_sql_exception $exception) {
    if ((int) $exception->getCode() !== 1062) {
        throw $exception;
    }

    redirectRegisterWithError('Tên đăng nhập hoặc email đã được sử dụng.', $oldValues);
}

$insertStatement->close();
unset($_SESSION['register_old'], $_SESSION['register_error'], $_SESSION['register_csrf_token']);
header('Location: login.php?rs=success');
exit();
