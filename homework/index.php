<?php
session_start();

$products  = $_SESSION['products'] ?? [];
$editIndex = isset($_GET['edit']) && filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) !== false
    ? (int) $_GET['edit']
    : null;

$editingProduct = ($editIndex !== null && isset($products[$editIndex])) ? $products[$editIndex] : null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm (Thêm / Sửa / Xóa)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 720px; margin: 30px auto; line-height: 1.5; }
        .form-row { margin-bottom: 10px; }
        .product-item { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
        .inline-form { display: inline; margin: 0; }
        .cancel-link { margin-left: 8px; }
    </style>
</head>
<body>
    <?php if ($editingProduct !== null): ?>
        <h1>Sửa sản phẩm</h1>
        <form action="process.php" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="index" value="<?= $editIndex ?>">

            <div class="form-row">
                <label for="productName">Tên sản phẩm:</label>
                <input
                    type="text"
                    id="productName"
                    name="productName"
                    value="<?= htmlspecialchars((string) $editingProduct['name'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-row">
                <label for="productPrice">Giá sản phẩm:</label>
                <input
                    type="number"
                    id="productPrice"
                    name="productPrice"
                    min="0"
                    step="any"
                    value="<?= htmlspecialchars((string) $editingProduct['price'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <button type="submit">Lưu thay đổi</button>
            <a class="cancel-link" href="index.php">Hủy</a>
        </form>
    <?php else: ?>
        <h1>Thêm sản phẩm mới</h1>
        <form action="process.php" method="post">
            <input type="hidden" name="action" value="add">

            <div class="form-row">
                <label for="productName">Tên sản phẩm:</label>
                <input type="text" id="productName" name="productName" required>
            </div>

            <div class="form-row">
                <label for="productPrice">Giá sản phẩm:</label>
                <input type="number" id="productPrice" name="productPrice" min="0" step="any" required>
            </div>

            <button type="submit">Thêm sản phẩm</button>
        </form>
    <?php endif; ?>

    <hr>

    <div id="productList">
        <h2>Danh sách sản phẩm</h2>
        <ul>
            <?php if (!empty($products) && is_array($products)): ?>
                <?php foreach ($products as $index => $product): ?>
                    <?php
                    $name  = htmlspecialchars((string) ($product['name'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $price = is_numeric($product['price'] ?? null)
                        ? number_format((float) $product['price'], 0, ',', '.')
                        : '0';
                    ?>
                    <li class="product-item">
                        <span><strong><?= $name ?></strong> - <?= $price ?> VNĐ</span>

                        <a href="index.php?edit=<?= $index ?>">Sửa</a>

                        <form class="inline-form" action="process.php" method="post" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="index" value="<?= $index ?>">
                            <button type="submit">Xóa</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Chưa có sản phẩm nào.</li>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>