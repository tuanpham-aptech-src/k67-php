<?php
session_start();
// clear các field trước khi xử lý
session_unset(); // chỉ dùng khi muốn clear toàn bộ session

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email !== "useremail@gmail.com" || $password !== "123456") {
        // lưu state lỗi.
        $_SESSION['response'] = [
            "success" => false,
            "message" => "Thông tin đăng nhập không chính xác."
        ];
        // navigate.
        header("Location: $APP_URL/index.php");
        exit;
    }
    // lưu state lỗi.
    $_SESSION['response'] = [
        "success" => true,
        "message" => "Đăng nhập thành công."
    ];
    header("Location: $APP_URL/index.php");
    exit;
}
// nên trả theo format chuẩn hơn không ...

echo "<h1>Phương thức không hợp lệ. Route này chỉ chấp nhận phương thức POST. Đang gửi lên: {$_SERVER['REQUEST_METHOD']}</h1>";

