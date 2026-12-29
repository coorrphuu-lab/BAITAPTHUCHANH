<?php
    require_once __DIR__ . '/connect.php';
    require_once __DIR__ . '/../Admin/model/product-image-catalog.php';
    $imageCatalog = get_product_image_catalog($conn);
    $productsByFolder = [];
    foreach ($imageCatalog as $imageProduct) {
        $productsByFolder[$imageProduct['folder']][] = $imageProduct;
    }
    $prd = 0;
    if (isset($_SESSION['cart']))
    {
        $prd = count($_SESSION['cart']);
    }
?>
<!DOCTYPE html>
<html lang="en">                                                                                        

<head>
    <meta charset="utf-8">
    <met    a http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Fashion MyLiShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <meta name="title" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="description" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="keywords" content="Fashion MyLiShop - fashion mylishop" />
    <meta name="author" content="Hôih My" />
    <meta name="author" content="Y Blir" /> -->
    <link rel="icon" type="image/png" href="../Admin/images/logohong.png">

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->
    <link rel="stylesheet" type="text/css" href="../Admin/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../Admin/bower_components/bootstrap/dist/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <!-- <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js" charset="utf-8"></script> -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <!-- <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css'> -->

    <!-- customer js -->
    <!-- customer css -->
    <link rel="stylesheet" type="text/css" href="../Admin/css/animate.css">
    <link rel="stylesheet" type="text/css" href="../Admin/css/style.css">

</head>

<body>
    <!-- button top -->
    <a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- background -->
    <!-- <div class="container-fluid">
    </div> -->
    <!-- /background -->

    <!-- Header -->
    <?php
        if (file_exists(__DIR__ . '/header.php')) {
            include __DIR__ . '/header.php';
        }
    ?>
    <!-- /header -->

    <div class="main">
        <!-- slide -->
        <?php include __DIR__ . '/slide.php'; ?>
        <!-- class="clearfix" -->

        <!-- Banner -->
        <?php
            if (file_exists(__DIR__ . '/banner.php')) {
                include __DIR__ . '/banner.php';
            }
        ?>
        <!-- /banner -->

        <!-- Content -->
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="product-main">
                        <!-- sản phẩm mới -->
                        <div class="title-product-main">
                            <h3 class="section-title">Sản phẩm mới</h3>
                        </div>
                        <div class="content-product-main">
                            <div class="row">
                                <?php render_product_image_cards($productsByFolder['hangmoive'] ?? [], '../Admin/', '../Admin/detail.php'); ?>
                            </div><!-- /row -->
                        </div><!-- /sản phẩm mới -->

                        <!-- Thời Trang Nam -->
                        <div class="title-product-main">
                            <h3 class="section-title">Thời Trang Nam</h3>
                        </div>
                        <div class="content-product-main">
                            <div class="row">
                                <?php render_product_image_cards($productsByFolder['fashion_boy'] ?? [], '../Admin/', '../Admin/detail.php'); ?>
                            </div><!-- /row -->
                        </div><!-- /Thời Trang Nam -->

                        <!-- Thời Trang Nữ -->
                        <div class="title-product-main">
                            <h3 class="section-title">Thời Trang Nữ</h3>
                        </div>
                        <div class="content-product-main">
                            <div class="row">
                                <?php render_product_image_cards($productsByFolder['fashion_girl'] ?? [], '../Admin/', '../Admin/detail.php'); ?>
                            </div><!-- /row -->
                        </div><!-- /Thời Trang Nữ -->

                        <div class="title-product-main">
                            <h3 class="section-title">Giày dép</h3>
                        </div>
                        <div class="content-product-main">
                            <div class="row">
                                <?php render_product_image_cards($productsByFolder['shoes'] ?? [], '../Admin/', '../Admin/detail.php'); ?>
                            </div>
                        </div>

                    </div> <!-- /product-main -->
                </div> <!-- /col -->

            </div><!-- /row -->
        </div><!-- /container -->
    </div>
    <!-- /main -->
    <!-- partner -->
    <div class="container">
        <div class="title-product-main">
            <h3 class="section-title">Hãng Thời Trang Nổi Tiếng</h3>
        </div>
        <?php
            if (file_exists(__DIR__ . '/partner.php')) {
                include __DIR__ . '/partner.php';
            }
        ?>
    </div>
    <!-- /partner -->

    <!-- footer -->
    <div class="container">
        <?php
            if (file_exists(__DIR__ . '/footer.php')) {
                include __DIR__ . '/footer.php';
            }
        ?>
    </div>
    <!-- /footer -->

    <script type="text/javascript" src="https://forum.vietdesigner.net/data/codes/snowstorm.js"></script>
</body>

</html>