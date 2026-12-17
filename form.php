<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính điểm trung bình học kỳ</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: inline-block; width: 120px; }
        input, select { padding: 5px; width: 200px; }
        button { padding: 6px 15px; cursor: pointer; }
        .result { margin-top: 20px; font-weight: bold; color: #2c3e50; }
    </style>
</head>
<body>

    <h2>Chương trình tính điểm trung bình năm học</h2>

    <!-- Form nhập liệu -->
    <form method="POST" action="">
        <div class="form-group">
            <label for="nam_hoc">Chọn năm học:</label>
            <select name="nam_hoc" id="nam_hoc" required>
                <option value="1">Năm 1</option>
                <option value="2">Năm 2</option>
            </select>
        </div>

        <div class="form-group">
            <label for="diem_k1">Điểm Kỳ 1:</label>
            <input type="number" step="0.1" min="0" max="10" name="diem_k1" id="diem_k1" required>
        </div>

        <div class="form-group">
            <label for="diem_k2">Điểm Kỳ 2:</label>
            <input type="number" step="0.1" min="0" max="10" name="diem_k2" id="diem_k2" required>
        </div>

        <button type="submit" name="tinh_diem">Tính điểm</button>
    </form>

    <?php
    // Kiểm tra khi form được submit
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tinh_diem'])) {
        // Lấy dữ liệu và ép kiểu an toàn
        $nam_hoc = isset($_POST['nam_hoc']) ? intval($_POST['nam_hoc']) : 1;
        $diem_k1 = isset($_POST['diem_k1']) ? floatval($_POST['diem_k1']) : 0;
        $diem_k2 = isset($_POST['diem_k2']) ? floatval($_POST['diem_k2']) : 0;
        
        $dtb = 0;

        // Xử lý điều kiện tính điểm theo yêu cầu
        if ($nam_hoc == 1) {
            $dtb = ($diem_k1 + $diem_k2) / 2;
        } elseif ($nam_hoc == 2) {
            $dtb = ($diem_k1 + $diem_k2) / 3;
        }

        // Làm tròn kết quả 2 chữ số thập phân cho đẹp
        $dtb_rounded = round($dtb, 2);

        // Hiển thị kết quả ra màn hình
        echo "<div class='result'>";
        echo "Kết quả xét cho: <strong>Năm học $nam_hoc</strong><br>";
        echo "Điểm Kỳ 1: $diem_k1 | Điểm Kỳ 2: $diem_k2<br>";
        echo "Điểm trung bình tính được: <span style='color: red;'>$dtb_rounded</span>";
        echo "</div>";
    }
    ?>

</body>
</html>