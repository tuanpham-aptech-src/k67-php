<?php
// Thông tin kết nối
$host = 'localhost';
$port = '3306'; // Port tùy chỉnh
$dbname = 'hello_php'; // Thay bằng tên database thực tế
$username = 'root';
$password = 'admin';

try {
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET NAMES 'utf8'");
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
    exit();
}
?>