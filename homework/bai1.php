<?php
    // Khởi tạo biến
    $hk1 = "";
    $hk2 = "";
    $nam = "1";
    $dtb = "";
    $xeploai = "";
    $errors = []; // Dùng mảng để lưu tất cả lỗi cùng lúc

    // Kiểm tra form được gửi bằng POST
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Nhận dữ liệu và chuẩn hóa dấu phẩy thành dấu chấm (VD: 8,5 -> 8.5)
        $hk1 = str_replace(',', '.', trim($_POST["hk1"] ?? ""));
        $hk2 = str_replace(',', '.', trim($_POST["hk2"] ?? ""));
        $nam = $_POST["nam"] ?? "";

        // 1. Validate điểm học kỳ 1
        if ($hk1 === "") {
            $errors[] = "Vui lòng nhập điểm học kỳ 1!";
        } elseif (!is_numeric($hk1)) {
            $errors[] = "Điểm học kỳ 1 phải là số!";
        } elseif ((float)$hk1 < 0 || (float)$hk1 > 10) {
            $errors[] = "Điểm học kỳ 1 phải nằm trong khoảng từ 0 đến 10!";
        }

        // 2. Validate điểm học kỳ 2
        if ($hk2 === "") {
            $errors[] = "Vui lòng nhập điểm học kỳ 2!";
        } elseif (!is_numeric($hk2)) {
            $errors[] = "Điểm học kỳ 2 phải là số!";
        } elseif ((float)$hk2 < 0 || (float)$hk2 > 10) {
            $errors[] = "Điểm học kỳ 2 phải nằm trong khoảng từ 0 đến 10!";
        }

        // 3. Validate năm học
        if (!in_array($nam, ["1", "2"], true)) {
            $errors[] = "Vui lòng chọn năm học hợp lệ!";
        }

        // 4. Nếu không có lỗi nào thì tiến hành tính toán
        if (empty($errors)) {
            $diem1 = (float)$hk1;
            $diem2 = (float)$hk2;

            // Tính điểm trung bình
            if ($nam === "1") {
                $dtb = ($diem1 + $diem2) / 2;
            } else {
                $dtb = ($diem1 + $diem2 * 2) / 3;
            }

            // Làm tròn 2 chữ số thập phân trước khi xếp loại
            $dtb = round($dtb, 2);

            // Xếp loại
            if ($dtb >= 9) {
                $xeploai = "Học sinh Xuất sắc";
            } elseif ($dtb >= 8) {
                $xeploai = "Học sinh Giỏi";
            } elseif ($dtb >= 7) {
                $xeploai = "Học sinh Khá";
            } elseif ($dtb >= 5) {
                $xeploai = "Học sinh Trung bình";
            } else {
                $xeploai = "Học sinh Kém";
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng Điểm</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 10px; }
        label { display: inline-block; width: 130px; }
        .error { color: red; margin: 5px 0; }
        .result { color: green; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Bảng Điểm</h2>

    <form method="post" action="">
        <div class="form-group">
            <label for="hk1">Học kỳ 1:</label>
<input type="number" id="hk1" name="hk1" step="0.01" min="0" max="10" required
                   value="<?php echo htmlspecialchars($hk1); ?>">
        </div>

        <div class="form-group">
            <label for="hk2">Học kỳ 2:</label>
            <input type="number" id="hk2" name="hk2" step="0.01" min="0" max="10" required
                   value="<?php echo htmlspecialchars($hk2); ?>">
        </div>

        <div class="form-group">
            <label for="nam">Năm:</label>
            <select id="nam" name="nam" required>
                <option value="1" <?php if ($nam === "1") echo "selected"; ?>>1</option>
                <option value="2" <?php if ($nam === "2") echo "selected"; ?>>2</option>
            </select>
        </div>

        <div class="form-group">
            <label for="dtb">Điểm trung bình:</label>
            <input type="text" id="dtb" value="<?php echo $dtb; ?>" readonly>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $err): ?>
                    <p style="margin: 3px 0;">• <?php echo htmlspecialchars($err); ?></p>
                <?php endforeach; ?>
            </div>
        <?php elseif ($xeploai !== ""): ?>
            <p class="result">Xếp loại: <?php echo htmlspecialchars($xeploai); ?></p>
        <?php endif; ?>

        <button type="submit">OK</button>
        <button type="button" onclick="window.location.href=window.location.pathname;">Cancel</button>
    </form>

</body>
</html>