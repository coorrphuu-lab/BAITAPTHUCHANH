<?php
$students = ["Nam", "Cương", "Hoa", "Phuong", "Lan", "Ngoc", "Phuc", "Loc", "Tho", "Tinh"];
$search = trim($_POST["search"] ?? "");
$message = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    $message = "Vui lòng gửi từ biểu mẫu tìm kiếm.";
} elseif ($search === "") {
    $message = "Vui lòng nhập tên cần tìm.";
} elseif (in_array($search, $students, true)) {
    $message = "Tìm thấy: " . htmlspecialchars($search, ENT_QUOTES, "UTF-8");
} else {
    $message = "Không tìm thấy: " . htmlspecialchars($search, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả tìm kiếm</title>
</head>
<body>
    <p><?= $message ?></p>
    <a href="formtimkiem.php">Tìm kiếm lại</a>
</body>
</html>