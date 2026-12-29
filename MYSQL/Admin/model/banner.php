<div class="container">
    <div class="banner wow lightSpeedIn">
        <div class="row">
            <?php
                require_once __DIR__ . '/connect.php';
                $result = mysqli_query(
                    $conn,
                    "SELECT image, name FROM products WHERE image IS NOT NULL AND image <> '' ORDER BY id DESC LIMIT 4"
                );
                $banners = mysqli_fetch_all($result, MYSQLI_ASSOC);
                if ($banners) {
                    echo "<h3 class='title text-center'>Sản phẩm nổi bật</h3>";
                }
                foreach ($banners as $banner) {
                    $image = trim((string) $banner['image']);
                    if ($image !== '' && !preg_match('/^(?:[a-z][a-z0-9+.-]*:|\\/\\/|\\/)/i', $image)) {
                        if (!is_file(dirname(__DIR__) . '/' . $image) && is_file(dirname(__DIR__) . '/../' . $image)) {
                            $image = '../' . $image;
                        }
                    }
            ?>
            <div class="col-md-3 col-sm-4">
                <div class="thumbnail">
                    <div class="banner">
                        <img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($banner['name'], ENT_QUOTES, 'UTF-8'); ?>" width="100%" height="160">
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>