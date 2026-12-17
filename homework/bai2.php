<?php
session_start();

// Khởi tạo danh sách sản phẩm mặc định vào Session nếu chưa có
if (!isset($_SESSION['products'])) {
    $sharedImage = 'https://magentavintage.vn/wp-content/uploads/2025/10/91.jpg';
    $_SESSION['products'] = [
        'product1' => [
            'name' => 'Áo Dài Truyền Thống Lụa Hà Đông',
            'price' => 100,
            'image' => $sharedImage
        ],
        'product2' => [
            'name' => 'Áo Dài Cách Tân Gấm Hoa Sen',
            'price' => 200,
            'image' => $sharedImage
        ],
        'product3' => [
            'name' => 'Áo Dài Vintage Họa Tiết Cổ Điển',
            'price' => 150,
            'image' => $sharedImage
        ],
        'product4' => [
            'name' => 'Áo Dài Tơ Tằm Thêu Tay Cao Cấp',
            'price' => 250,
            'image' => $sharedImage
        ]
    ];
}

// 1. XỬ LÝ XÓA SẢN PHẨM
if (isset($_GET['delete'])) {
    $idToDelete = $_GET['delete'];
    if (isset($_SESSION['products'][$idToDelete])) {
        unset($_SESSION['products'][$idToDelete]);
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// 2. XỬ LÝ THÊM HOẶC CẬP NHẬT SẢN PHẨM
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $image = trim($_POST['image']);
    
    // Nếu người dùng không nhập link ảnh, dùng ảnh mặc định
    if (empty($image)) {
        $image = 'https://magentavintage.vn/wp-content/uploads/2025/10/91.jpg';
    }

    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        // Cập nhật sản phẩm đang có
        $id = $_POST['product_id'];
        $_SESSION['products'][$id] = [
            'name' => $name,
            'price' => $price,
            'image' => $image
        ];
    } else {
        // Thêm sản phẩm mới với ID duy nhất
        $newId = 'product_' . uniqid();
        $_SESSION['products'][$newId] = [
            'name' => $name,
            'price' => $price,
            'image' => $image
        ];
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// 3. LẤY THÔNG TIN SẢN PHẨM ĐỂ SỬA (NẾU CÓ)
$editId = '';
$editProduct = ['name' => '', 'price' => '', 'image' => ''];
if (isset($_GET['edit']) && isset($_SESSION['products'][$_GET['edit']])) {
    $editId = $_GET['edit'];
    $editProduct = $_SESSION['products'][$editId];
}

// Khôi phục lại dữ liệu mẫu ban đầu (Tùy chọn tiện ích)
if (isset($_GET['reset'])) {
    unset($_SESSION['products']);
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

$products = $_SESSION['products'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Danh sách Áo Dài</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

    <div class="container mt-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">Quản lý Sản phẩm Áo Dài</h2>
            <a href="?reset=1" class="btn btn-outline-secondary btn-sm" onclick="return confirm('Khôi phục lại danh sách gốc?')">Khôi phục dữ liệu mẫu</a>
        </div>

        <!-- FORM THÊM / SỬA SẢN PHẨM -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <strong><?= $editId ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm mới' ?></strong>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <!-- Input ẩn lưu ID khi đang ở chế độ Sửa -->
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($editId) ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required 
                                   placeholder="Nhập tên áo dài..." 
                                   value="<?= htmlspecialchars($editProduct['name']) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Giá ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price" class="form-control" required 
                                   placeholder="Ví dụ: 150" 
                                   value="<?= htmlspecialchars($editProduct['price']) ?>">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Link hình ảnh (URL)</label>
                            <input type="url" name="image" class="form-control" 
                                   placeholder="Để trống sẽ dùng ảnh mặc định" 
                                   value="<?= htmlspecialchars($editProduct['image']) ?>">
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button type="submit" class="btn <?= $editId ? 'btn-warning' : 'btn-success' ?>">
                            <?= $editId ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?>
                        </button>
                        <?php if ($editId): ?>
<a href="<?= strtok($_SERVER["REQUEST_URI"], '?') ?>" class="btn btn-secondary">Hủy sửa</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- DANH SÁCH SẢN PHẨM -->
        <div class="row g-3">
            <?php if (empty($products)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">Chưa có sản phẩm nào. Hãy thêm sản phẩm mới!</div>
                </div>
            <?php else: ?>
                <?php foreach ($products as $key => $value): ?>
                    <div class="col-sm-6 col-md-3">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= htmlspecialchars($value['image']) ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($value['name']) ?>"
                                 style="height: 280px; object-fit: cover;">
                            <div class="card-body text-center d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($value['name']) ?></h5>
                                <p class="card-text text-danger fw-bold mt-auto">Price: $<?= htmlspecialchars($value['price']) ?></p>
                            </div>
                            <div class="card-footer bg-white border-top-0 d-flex justify-content-center gap-2 pb-3">
                                <a href="?edit=<?= urlencode($key) ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="?delete=<?= urlencode($key) ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">Xóa</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>