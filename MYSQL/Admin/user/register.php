<?php
session_start();

if (empty($_SESSION['register_csrf_token'])) {
    $_SESSION['register_csrf_token'] = bin2hex(random_bytes(32));
}

$errorMessage = $_SESSION['register_error'] ?? '';
$oldValues = $_SESSION['register_old'] ?? [];
unset($_SESSION['register_error'], $_SESSION['register_old']);

function escapeRegisterValue($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>MyLiShop Fashion</title>
    <link rel="icon" type="image/png" href="../images/logohong.png">
    <meta name="viewport" content = "width=device-width, initial-scale =1">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="My đẹp trai">
    <meta name="author" content="Hôih My handsome">
    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/jquery-1.9.1.min.js"></script>
    <!-- Javascript Custom -->
    <script src="../js/mylishop.js" type="text/javascript" charset="utf-8" async defer></script>
    <!-- Bootstrap Custom CSS -->
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-offset-3 col-md-6 col-sm-6 col-xs-12 c">
                <div class="panel panel-danger register">
                    <!-- panel heading -->
                    <div class="panel-heading">
                        <center><h4><strong> ĐĂNG KÝ TÀI KHOẢN </strong></h4></center>
                    </div><!-- /panel heading -->

                    <form action="register-back.php" method="POST" name="myForm" onsubmit="return validateForm();">
                        <div class="panel-body">
                            <?php if ($errorMessage !== '') { ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo escapeRegisterValue($errorMessage); ?>
                                </div>
                            <?php } ?>
                            <input type="hidden" name="csrf_token"
                                value="<?php echo escapeRegisterValue($_SESSION['register_csrf_token']); ?>">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12 separator">

                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-user-circle"></i></span>
                                            <input type="text" class="form-control" name="fullname" maxlength="120"
                                                placeholder="Nhập họ tên đầy đủ của bạn" required
                                                value="<?php echo escapeRegisterValue($oldValues['fullname'] ?? ''); ?>">
                                        </div>
                                    </div><!-- /form-group -->

                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-user fa-lg"></span></span>
                                            <input type="text" class="form-control" name="username" minlength="4" maxlength="30"
                                                placeholder="Nhập tên đăng ký của bạn" autocomplete="username" required
                                                value="<?php echo escapeRegisterValue($oldValues['username'] ?? ''); ?>">
                                        </div>
                                    </div><!-- /form-group -->

                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-envelope"></span></span>
                                            <input type="email" class="form-control" name="email" maxlength="254"
                                                placeholder="Nhập email của bạn" autocomplete="email" required
                                                value="<?php echo escapeRegisterValue($oldValues['email'] ?? ''); ?>">
                                        </div>
                                    </div><!-- /form-group -->

                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-phone fa-lg"></span></span>
                                            <input type="tel" pattern="[0-9]{9,11}" minlength="9" maxlength="11"
                                            class="form-control" name="phone" placeholder="Nhập số điện thoại của bạn" autocomplete="tel" required
                                            value="<?php echo escapeRegisterValue($oldValues['phone'] ?? ''); ?>">
                                        </div>
                                    </div><!-- /form-group -->

                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><span class="fa fa-address-book"></span></span>
                                            <input type="text" class="form-control" name="address" maxlength="255"
                                                placeholder="Nhập địa chỉ của bạn" autocomplete="street-address" required
                                                value="<?php echo escapeRegisterValue($oldValues['address'] ?? ''); ?>">
                                        </div>
                                    </div><!-- /form-group -->

                                    <!-- password -->
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-6">
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <span class="input-group-addon"><span class="fa fa-lock fa-lg"></span></span>
                                                    <input type="password" class="form-control" name="password" minlength="8" maxlength="72"
                                                        placeholder="Nhập mật khẩu của bạn" autocomplete="new-password" required />
                                                </div>
                                            </div>
                                        </div><!-- /col -->
                                        <div class="col-xs-12 col-sm-6 col-md-6">
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <span class="input-group-addon"><span class="fa fa-lock fa-lg"></span></span>
                                                    <input type="password" class="form-control" name="confirmPassword" id="password_confirmation"
                                                        minlength="8" maxlength="72" placeholder="Nhập lại mật khẩu của bạn"
                                                        autocomplete="new-password" tabindex="6" required />
                                                </div><!-- /input-group -->
                                            </div><!-- /form-group -->
                                        </div><!-- /col -->
                                    </div><!-- /row -->
                                    <!-- /.password -->
                                </div><!-- /col -->
                            </div><!-- /row -->

                            <div class="row">
                                <div class="btSubmit">
                                    <div class="col-xs-12 col-md-6 col-md-offset-3">
                                        <input type="submit" class="btn btn-info btn-block btn-lg" name="submit" value="Đăng ký">
                                    </div><!-- /col -->
                                </div><!-- /btnSubmit -->
                            </div><!-- /row -->
                        </div><!-- /panel-body -->
                    </form>

                    <!-- panel-footer -->
   

                </div><!-- /register -->
            </div><!-- /col -->
        </div><!-- /row -->
    </div><!-- /container -->
</body>
</html>
