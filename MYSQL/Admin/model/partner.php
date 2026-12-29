<div class="container">
    <div class="banner wow bounceInLeft">
        <div class="row">
            <?php
                require_once __DIR__ . '/connect.php';
                $slidesTable = mysqli_query($conn, "SHOW TABLES LIKE 'slides'");
                if (mysqli_num_rows($slidesTable) > 0) {
                    $result = mysqli_query($conn, "SELECT image FROM slides WHERE status=3");
                    while ($kq = mysqli_fetch_assoc($result)) {
                        $image = trim((string) $kq['image']);
                        if ($image !== '' && !preg_match('/^(?:[a-z][a-z0-9+.-]*:|\\/\\/|\\/)/i', $image)) {
                            if (!is_file(dirname(__DIR__) . '/' . $image) && is_file(dirname(__DIR__) . '/../' . $image)) {
                                $image = '../' . $image;
                            }
                        }
            ?>                        
                    <div class="col-md-2 col-sm-4">
                        <div class="thumbnail">
                            <div class="banner">
                                <img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="Thương hiệu thời trang" width="100%" height="100">
                            </div>
                        </div>
                    </div>
                <?php
                    }
                }
                ?>
        </div>
    </div>
</div>