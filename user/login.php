<?php 
	require_once('../model/connect.php');

	if (isset($_GET['error'])) {
		$error = "Vui lòng kiểm tra lại tài khoản hoặc mật khẩu của bạn!";
	}
	else {
		$error = "";
	}

	if (isset($_GET['rs'])) {
		echo "<script type=\"text/javascript\">alert(\"Bạn đã đăng ký thành công!\");</script>";
		echo "<script type=\"text/javascript\">alert(\"Vui lòng đăng nhập để mua hàng!\");</script>";
	}
	if (isset($_GET['rf'])) {
		echo "<script type=\"text/javascript\">alert(\"Đăng ký thất bại!\");</script>";
	}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MyLiShop Fashion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/logohong.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css'>
    <script src='../js/wow.js'></script>
    <script type="text/javascript" src="../js/mylishop.js"></script>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>

<body>

    <!-- header -->
    <header>
        <div class="container-fluid header_top wow bounceIn" data-wow-delay="0.1s">
            <div class="col-sm-10 col-md-10">
                <div class="header_top_left">
                    <span><i class="fa fa-phone"></i></span>
                    <span>01697 450 200 | 0926 055 983</span>&nbsp;&nbsp;&nbsp;
                    <span><i class="fa fa-envelope-o"></i></span>
                    <span>admin@mylishop.com.vn</span>
                </div>
            </div>
            <div class="col-sm-2 col-md-2">
                <div class="header_top_right">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-rss"></i></a>
                    <a href="#"><i class="fa fa-youtube"></i></a>
                    <a href="#"><i class="fa fa-google-plus"></i></a>
                    <a href="#"><i class="fa fa-linkedin"></i></a>
                </div>
            </div>
            <div class="clear-fix"></div>
        </div>

        <div class="container">
            <div class="title">
                <a href="../index.php">
                    <img src="../images/logohong.png" width="260px;" height="180px;">
                </a>
            </div>

            <div class="col-sm-12 col-md-12 account">
                <div class="row">
                    <?php
	                    if(isset($_SESSION['username']))
	                    {
	                ?>
                    <i class="fa fa-user fa-lg"></i>
                    <span><?php echo $_SESSION['username']?></span> &nbsp;
                    <span>
                        <i class="fa fa-sign-out"></i>
                        <a href="user/logout.php"> Đăng xuất </a>
                    </span>
                    <?php } else { ?>
                    <i class="fa fa-user fa-lg"></i>
                    <a href="login.php"> Đăng nhập </a> &nbsp;
                    <i class="fa fa-users fa-lg"></i>
                    <a href="register.php"> Đăng ký </a>
                    <?php } ?>
                </div>
            </div>
            <div class="clearfix"></div>

            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse"
                            data-target="#bs-example-navbar-collapse-1">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>

                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav">
                            <li><a href="../index.php">Trang Chủ</a></li>
                            <li><a href="../introduceshop.php">Dịch Vụ</a></li>
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    Sản Phẩm <b class="fa fa-caret-down"></b>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a href="../fashionboy.php">Thời Trang Nam</a></li>
                                    <li class="divider"></li>
                                    <li><a href="../fashiongirl.php">Thời Trang Nữ</a></li>
                                    <li class="divider"></li>
                                    <li><a href="../newproduct.php">Hàng Mới Về</a></li>
                                </ul>
                            </li>
                            <li><a href="../lienhe.php">Liên Hệ</a></li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <div class="container" style="margin-top: 40px;">
        <div class="row">
            <div class="col-sm-6 col-md-4 col-md-offset-4">
                <div class="panel panel-danger">

                    <div class="panel-heading">
                        <center>
                            <h4><strong> ĐĂNG NHẬP VÀO TÀI KHOẢN </strong></h4>
                        </center>
                        <p style="color: red;"><?php echo $error; ?></p>
                    </div>

                    <div class="panel-body">
                        <form action="login-back.php" method="post">
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập"
                                        required>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Mật khẩu"
                                        required>
                                </div>
                            </div>

                            <input type="submit" name="submit" class="btn btn-info btn-block btn-lg" value="Đăng nhập">
                        </form>
                    </div>

                    <!-- ✅ CHỈ PHẦN NÀY ĐƯỢC THAY -->
                    <div class="panel-footer">
                        <p>
                            <a href="../forgot-password.php" style="float:left;">
                                Quên mật khẩu?
                            </a>
                            <span style="float:right;">
                                Chưa có tài khoản?
                                <a href="register.php"> Đăng ký </a>
                            </span>
                        </p>
                        <div style="clear:both;"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</body>

</html>