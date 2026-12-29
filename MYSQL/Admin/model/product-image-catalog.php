<?php

function get_product_image_catalog(mysqli $conn): array
{
    $productsByImage = [];
    $productsResult = mysqli_query(
        $conn,
        'SELECT id, image, name, price FROM products ORDER BY id DESC'
    );

    while ($product = mysqli_fetch_assoc($productsResult)) {
        $imageName = strtolower(basename(str_replace('\\', '/', $product['image'])));
        if ($imageName !== '' && !isset($productsByImage[$imageName])) {
            $productsByImage[$imageName] = $product;
        }
    }

    $imageFolders = [
        'hangmoive' => 'Sản phẩm mới',
        'fashion_boy' => 'Thời trang nam',
        'fashion_girl' => 'Thời trang nữ',
        'shoes' => 'Giày dép',
    ];
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
    $catalog = [];
    $imagesRoot = dirname(__DIR__) . '/images';

    foreach ($imageFolders as $folder => $category) {
        $files = glob($imagesRoot . '/' . $folder . '/*');
        if ($files === false) {
            continue;
        }

        foreach ($files as $filePath) {
            if (!is_file($filePath) || !in_array(strtolower(pathinfo($filePath, PATHINFO_EXTENSION)), $imageExtensions, true)) {
                continue;
            }

            $fileName = basename($filePath);
            $matchingProduct = $productsByImage[strtolower($fileName)] ?? null;
            $fileTitle = pathinfo($fileName, PATHINFO_FILENAME);
            $fileTitle = preg_replace('/[_-]+/', ' ', $fileTitle);

            $catalog[] = [
                'id' => $matchingProduct === null ? null : (int) $matchingProduct['id'],
                'image' => 'images/' . $folder . '/' . $fileName,
                'file_name' => $fileName,
                'name' => trim($fileTitle),
                'database_name' => $matchingProduct['name'] ?? '',
                'price' => $matchingProduct['price'] ?? null,
                'category' => $category,
                'folder' => $folder,
            ];
        }
    }

    return $catalog;
}

function normalize_product_search_text(string $text): string
{
    $transliterated = function_exists('iconv')
        ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text)
        : false;
    if ($transliterated !== false) {
        $text = $transliterated;
    }

    $text = strtolower($text);
    $normalized = preg_replace('/[^a-z0-9]+/', ' ', $text);
    return trim($normalized === null ? $text : $normalized);
}

function search_product_image_catalog(array $catalog, string $searchTerm): array
{
    $query = normalize_product_search_text($searchTerm);
    if ($query === '') {
        return [];
    }

    return array_values(array_filter($catalog, static function ($product) use ($query) {
        $searchableText = normalize_product_search_text(
            $product['name'] . ' ' . $product['database_name'] . ' ' .
            $product['file_name'] . ' ' . $product['category']
        );
        return strpos($searchableText, $query) !== false;
    }));
}

function render_product_image_cards(array $products, string $imagePrefix = '', string $detailPath = 'detail.php'): void
{
    foreach ($products as $product) {
        $imageUrl = $imagePrefix . $product['image'];
        ?>
        <div class="col-md-3 col-sm-6 text-center">
            <div class="thumbnail">
                <div class="hoverimage1">
                    <img src="<?php echo htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>"
                        width="100%" height="300">
                </div>
                <div class="name-product">
                    <?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div class="price">
                    <?php if ($product['price'] === null) { ?>
                        Giá: Liên hệ
                    <?php } else { ?>
                        Giá: <?php echo htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8'); ?><sup> đ</sup>
                    <?php } ?>
                </div>
                <?php if ($product['id'] !== null) { ?>
                    <div class="product-info">
                        <a href="<?php echo htmlspecialchars($detailPath, ENT_QUOTES, 'UTF-8'); ?>?id=<?php echo $product['id']; ?>">
                            <button type="button" class="btn btn-primary">
                                <label style="color: red;">&hearts;</label> Chi Tiết
                                <label style="color: red;">&hearts;</label>
                            </button>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
        <?php
    }
}
