<?php
    require_once __DIR__ . '/connect.php';
    $slideResult = mysqli_query(
        $conn,
        "SELECT image, name FROM products WHERE image IS NOT NULL AND image <> '' ORDER BY id DESC LIMIT 5"
    );
    $slides = mysqli_fetch_all($slideResult, MYSQLI_ASSOC);
    $slideImageUrl = static function ($image) {
        $image = trim((string) $image);
        if ($image === '' || preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/|\/)/i', $image)) {
            return $image;
        }
        if (is_file(dirname(__DIR__) . '/' . $image)) {
            return $image;
        }
        if (is_file(dirname(__DIR__) . '/../' . $image)) {
            return '../' . $image;
        }
        return $image;
    };
?>
<content>
    <div class="container">
        <div class=" col-sm-12 col-md-12 wow zoomIn">
            <div id="myCarousel" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                    <?php foreach ($slides as $index => $slide) { ?>
                    <li data-target="#myCarousel" data-slide-to="<?php echo $index; ?>"
                        class="<?php echo $index === 0 ? 'active' : ''; ?>"></li>
                    <?php } ?>
                </ol>

                <!-- Wrapper for slides -->
                <div class="carousel-inner">
                    <?php foreach ($slides as $index => $slide) { ?>
                    <div class="item<?php echo $index === 0 ? ' active' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($slideImageUrl($slide['image']), ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($slide['name'], ENT_QUOTES, 'UTF-8'); ?>"
                            style="width:100%; height: 100%;">
                    </div>
                    <?php } ?>
                </div>

                <!-- Left and right controls -->
                <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                    <!-- <span class="fa fa-chevron-left"></span> -->
                    <span class="sr-only">Previous</span>
                </a>
                <a class="right carousel-control" href="#myCarousel" data-slide="next">
                    <!-- <span class="fa fa-chevron-right"></span> -->
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div><!-- /col -->
    </div><!-- /row -->

    </div><!-- /container -->
</content>