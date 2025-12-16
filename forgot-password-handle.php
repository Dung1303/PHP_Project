<?php
require_once('model/connect.php');
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

// 1. Nhận email
$email = $_POST['email'];

// 2. Kiểm tra email tồn tại
$result = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($result) == 0) {
    die("Email không tồn tại trong hệ thống");
}

// 3. Tạo token ngẫu nhiên
$token = bin2hex(random_bytes(32));

// 4. Thời gian hết hạn (15 phút)
$expire = date("Y-m-d H:i:s", strtotime("+15 minutes"));

// 5. Lưu token vào database
mysqli_query($conn, "
    UPDATE users 
    SET reset_token='$token', reset_token_expire='$expire'
    WHERE email='$email'
");

// 6. Tạo link reset
$link = "http://localhost/PHP_Project/reset-password.php?token=$token";$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'nguyentdung1326@gmail.com';
$mail->Password = 'zvpa xhla wjoj dsxz';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;

$mail->setFrom('nguyentdung1326@gmail.com', 'DungShop');
$mail->addAddress($email);

$mail->isHTML(true);
$mail->CharSet = 'UTF-8';
$mail->Subject = 'Đặt lại mật khẩu DungShop';

$mail->Body = "
    <p>Bạn đã yêu cầu đặt lại mật khẩu.</p>
    <p>Vui lòng click vào link bên dưới (link có hiệu lực 15 phút):</p>
    <a href='$link'>$link</a>
";

$mail->send();

echo "Vui lòng kiểm tra email để đặt lại mật khẩu!";