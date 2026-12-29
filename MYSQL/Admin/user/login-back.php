<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Phương thức không được hỗ trợ.');
}

$csrfToken = $_POST['csrf_token'] ?? '';
if (!is_string($csrfToken) || !hash_equals($_SESSION['login_csrf_token'] ?? '', $csrfToken)) {
    $_SESSION['login_error'] = 'Phiên đăng nhập không hợp lệ. Vui lòng thử lại.';
    header('Location: login.php?error=wrong');
    exit();
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
if (!is_string($username) || !is_string($password) || $username === '' || $password === '') {
    $_SESSION['login_error'] = 'Vui lòng nhập tên đăng nhập và mật khẩu.';
    header('Location: login.php?error=wrong');
    exit();
}

require_once __DIR__ . '/../model/connect.php';
require_once __DIR__ . '/../model/user-schema.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
ensure_user_table($conn);

$statement = $conn->prepare(
    'SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1'
);
$statement->bind_param('s', $username);
$statement->execute();
$account = $statement->get_result()->fetch_assoc();
$statement->close();

if ($account === null || !password_verify($password, $account['password_hash'])) {
    $_SESSION['login_error'] = 'Tên đăng nhập hoặc mật khẩu không hợp lệ.';
    header('Location: login.php?error=wrong');
    exit();
}

session_regenerate_id(true);
$_SESSION['username'] = $account['username'];
$_SESSION['id-user'] = (int) $account['id'];
unset($_SESSION['login_error'], $_SESSION['login_csrf_token']);
header('Location: ../index.php?ls=success');
exit();
