<?php
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    // Tiếp tục xử lý logic đặt lại mật khẩu
} else {
    // Xử lý trường hợp không có token (ví dụ: chuyển hướng người dùng về trang chủ hoặc hiển thị thông báo lỗi)
    echo "Lỗi: Không tìm thấy token đặt lại mật khẩu.";
    exit;
}
?>

<form action="reset-password-handle.php" method="POST">
    <input type="hidden" name="token" value="<?php echo $token; ?>">
    <input type="password" name="password" placeholder="Mật khẩu mới" required>
    <button type="submit">Cập nhật mật khẩu</button>
</form>