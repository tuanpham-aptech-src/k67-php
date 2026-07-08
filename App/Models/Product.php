<?php

namespace App\Models;
require_once __DIR__ . "/../Database/init.php";

use PDO;

class Product
{
    public function __construct(
        public int $id,
        public string $product_name,
        public string $description,
        public string $images,
        public float $regular_price,
        public float $sale_price,
        public int $brand_id,
        public int $category_id,
        public string $created_at,
    ) {}



    public static function all(): array
    {
        global $conn;
        // connect db và yêu cầu xử lý
        if (!$conn) {
            $host = 'localhost';
            $port = '3307'; // Port tùy chỉnh
            $dbname = 'hello_php'; // Thay bằng tên database thực tế
            $username = 'root';
            $password = '';
            $conn = new PDO(
                "mysql:host=$host;port=$port;dbname=$dbname",
                $username,
                $password
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->exec("SET NAMES 'utf8'");
        }
        $sqlRaw = "SELECT * from products";
        $data =  $conn->query($sqlRaw)->fetchAll();
        // $data = [];
        return $data;
    }
}


// Nâng cấp phần routing:
// - Tạo một class Router để khi register route & class_method (controller_method) tương ứng theo dạng
// route->get('/users', UserController::index());
// route->post('/users/create', UserController::store());
// route->post('/users/:id/update', UserController::update());

// Học trước phần DI - Dependencies Injection: nguyên lý hoạt động, bài toán giải quyết, phạm vi áp dụng, overuse.