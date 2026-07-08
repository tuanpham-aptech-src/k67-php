<?php
namespace App\Controllers;
// Controllers/ProductController.php — điều phối, KHÔNG viết SQL, KHÔNG in HTML
use App\Models\Product;

class ProductController
{
    // yêu cầu lấy toàn bộ danh sách product đang có
    public function index(): void 
    {
        $products = Product::all();          // gọi Model
        print_r($products);
        include __DIR__ . '/../Views/products/index.php';  // gắn View
    }
}