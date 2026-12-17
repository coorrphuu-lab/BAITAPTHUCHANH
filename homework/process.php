<?php
session_start();

if (!isset($_SESSION['products']) || !is_array($_SESSION['products'])) {
    $_SESSION['products'] = [];
}

$action = $_REQUEST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add') {
        $name  = trim($_POST['productName'] ?? '');
        $price = filter_var($_POST['productPrice'] ?? '', FILTER_VALIDATE_FLOAT);

        if ($name !== '' && $price !== false && $price >= 0) {
            $_SESSION['products'][] = [
                'name'  => $name,
                'price' => $price,
            ];
        }
    } elseif ($action === 'update') {
        $index = filter_var($_POST['index'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        $name  = trim($_POST['productName'] ?? '');
        $price = filter_var($_POST['productPrice'] ?? '', FILTER_VALIDATE_FLOAT);

        if ($index !== false && isset($_SESSION['products'][$index]) && $name !== '' && $price !== false && $price >= 0) {
            $_SESSION['products'][$index] = [
                'name'  => $name,
                'price' => $price,
            ];
        }
    } elseif ($action === 'delete') {
        $index = filter_var($_POST['index'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

        if ($index !== false && isset($_SESSION['products'][$index])) {
            unset($_SESSION['products'][$index]);
            // Đánh lại chỉ số mảng từ 0 để tránh lệch index khi sửa/xóa tiếp
            $_SESSION['products'] = array_values($_SESSION['products']);
        }
    }
}

header('Location: index.php');
exit;