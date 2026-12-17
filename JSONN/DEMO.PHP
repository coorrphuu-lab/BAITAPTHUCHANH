<?php
// Phải gọi session_start() và setcookie() TRƯỚC khi xuất bất kỳ nội dung HTML nào ra trình duyệt
$name = trim($_POST['name'] ?? '');
$mail = trim($_POST['mail'] ?? '');
$add  = trim($_POST['add'] ?? '');

$showInfo = false;
$cookieValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $name !== '' && $mail !== '' && $add !== '') {
    $cookieValue = $name . ' - ' . $mail . ' - ' . $add;
    // Trong PHP, tham số thứ 3 là expires (timestamp), không phải options (options là mảng)
    setcookie('khach_hang', $cookieValue, time() + 3600, '/');
    $showInfo = true;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin khách hàng</title>
    <style>
        .center { text-align: center; }
        .result-box {
            margin-top: 16px;
            color: #1E50C4;
        }
        .result-detail {
            color: #ffffff;
            background: #222;
            padding: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        <table>
            <tr class="center">
                <td colspan="2">THÔNG TIN ĐĂNG NHẬP</td>
            </tr>
            <tr>
                <td><label for="name">Họ và tên:</label></td>
                <td>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        size="20"
                        value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </td>
            </tr>
            <tr>
                <td><label for="mail">Email:</label></td>
                <td>
                    <input
                        type="email"
                        id="mail"
                        name="mail"
                        value="<?= htmlspecialchars($mail, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </td>
            </tr>
            <tr>
                <td><label for="add">Địa chỉ:</label></td>
                <td>
                    <input
                        type="text"
                        id="add"
                        name="add"
                        value="<?= htmlspecialchars($add, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </td>
            </tr>
            <tr class="center">
                <td colspan="2">
                    <button type="submit">Xác nhận</button>
                </td>
            </tr>
        </table>
    </form>

    <?php if ($showInfo): ?>
        <div class="result-box">
            <table>
                <tr class="center">
                    <td>
                        <div class="result-detail">
                            Thông tin khách hàng:<br>
                            <?= htmlspecialchars($cookieValue, ENT_QUOTES, 'UTF-8') ?><br>
                            <a href="cookies_doc.php">Click here!</a>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    <?php endif; ?>
</body>
</html>