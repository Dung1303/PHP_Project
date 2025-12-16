<?php
require_once('model/connect.php');

// 1. Kiểm tra METHOD và lấy dữ liệu
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Lỗi: Phương thức không hợp lệ.");
}

// Bắt đầu giao dịch (transaction) để đảm bảo hai thao tác (SELECT và UPDATE) được thực hiện thành công cùng nhau
mysqli_begin_transaction($conn);

try {
    // 2. Lấy dữ liệu và Xử lý bảo mật
    if (!isset($_POST['token'], $_POST['password'])) {
        throw new Exception("Thiếu thông tin cần thiết.");
    }
    
    $token = $_POST['token'];
    $new_password = $_POST['password'];

    // 3. Chuẩn bị truy vấn SELECT (Kiểm tra Token)
    // Hạn chế SQL Injection bằng cách sử dụng Prepared Statements
    $stmt = mysqli_prepare($conn, "
        SELECT id FROM users 
        WHERE reset_token = ?
        AND reset_token_expire > NOW()
    ");
    
    // Gắn biến $token vào truy vấn
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    if (mysqli_num_rows($result) === 0) {
        throw new Exception("Link không hợp lệ hoặc đã hết hạn.");
    }

    // 4. Mã hóa mật khẩu MỚI bằng phương pháp an toàn
    $password_hashed = password_hash($new_password, PASSWORD_DEFAULT);

    // 5. Chuẩn bị truy vấn UPDATE (Cập nhật Mật khẩu và Vô hiệu hóa Token)
    $stmt_update = mysqli_prepare($conn, "
        UPDATE users 
        SET password = ?,
            reset_token = NULL,
            reset_token_expire = NULL
        WHERE reset_token = ?
    ");
    
    // Gắn biến $password_hashed (s) và $token (s) vào truy vấn
    mysqli_stmt_bind_param($stmt_update, "ss", $password_hashed, $token);
    mysqli_stmt_execute($stmt_update);
    
    // Kiểm tra xem có hàng nào được cập nhật không
    if (mysqli_stmt_affected_rows($stmt_update) === 0) {
        throw new Exception("Không thể cập nhật mật khẩu. Vui lòng thử lại.");
    }
    
    mysqli_stmt_close($stmt_update);

    // 6. Hoàn thành giao dịch và Chuyển hướng
    mysqli_commit($conn);
    header("Location: login.php?status=password_reset_success");
    exit();

} catch (Exception $e) {
    // Nếu có lỗi, rollback giao dịch và hiển thị lỗi
    mysqli_rollback($conn);
    die($e->getMessage());
}

// Đóng kết nối
mysqli_close($conn);

?>