<?php
namespace App\Controllers;
// Controllers/ProductController.php — điều phối, KHÔNG viết SQL, KHÔNG in HTML
use App\Model\Product;

class ProductController
{
    // yêu cầu lấy toàn bộ danh sách product đang có
    public function index(): void 
    {
        $products = Product::all();          // gọi Model
        include __DIR__ . '/../view/product_list.php';  // gắn View
    }

    public function show(int $id): void
    {
        $product = Product::find($id);
        if (!$product) {
            http_response_code(404);
            echo '404 — Product not found';
            return;
        }
        include __DIR__ . '/../view/product_detail.php';
    }
}