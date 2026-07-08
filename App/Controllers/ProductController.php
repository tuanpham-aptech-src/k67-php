<?php
namespace App\Controllers;
// Controllers/ProductController.php — điều phối, KHÔNG viết SQL, KHÔNG in HTML

use App\Database\Database;
use App\Models\ProductModel;

class ProductController
{
    private ProductModel $productModel;

    public function __construct()
    {   
        $this->productModel = new ProductModel();
    }
    // yêu cầu lấy toàn bộ danh sách product đang có
    public function index(): void 
    {
        $products = $this->productModel->read();          // gọi Model
        include __DIR__ . '/../Views/products/index.php';  // gắn View
    }

    // yêu cầu lấy toàn bộ danh sách product đang có
    public function show(string|int $id): void 
    {
        $detail = $this->productModel->find($id);          // gọi Model
        include __DIR__ . '/../Views/products/index.php';  // gắn View
    }
}


// Route::get('/products', [ProductController::class, 'index']);
// route 
// - method: get (GET POST PUT PATCH DELETE OPTION của RESTFUL)
// - path: /products
// - handler: (new ProductController())->index()

// Route::get('/products/{id}', [ProductController::class, 'show'])
// route 
// - method: get (GET POST PUT PATCH DELETE OPTION của RESTFUL)
// - path: /products/:id trong đó :id là dynamic
// - handler: (new ProductController())->show()