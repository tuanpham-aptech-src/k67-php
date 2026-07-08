<?php
namespace App\Controllers;
// Controllers/ProductController.php — điều phối, KHÔNG viết SQL, KHÔNG in HTML

use App\Models\ProductModel;

class ProductController
{
    // yêu cầu lấy toàn bộ danh sách product đang có
    public function index(): void 
    {
        $products = (new ProductModel())->read();          // gọi Model
        include __DIR__ . '/../Views/products/index.php';  // gắn View
    }
}