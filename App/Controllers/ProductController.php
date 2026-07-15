<?php

namespace App\Controllers;
// Controllers/ProductController.php — điều phối, KHÔNG viết SQL, KHÔNG in HTML

use App\Database\Database;
use App\Models\ProductModel;
use ErrorException;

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
        $products = $this->productModel->read();
        $this->render('products/index', ['products'=>$products]);
    }

    // yêu cầu lấy toàn bộ danh sách product đang có
    public function show(string|int $id): void
    {
        $detail = $this->productModel->find($id);          // gọi Model
        include __DIR__ . '/../Views/products/detail.php';  // gắn View
    }

    public function store(array $data)
    {
        // tiếp nhận
        // validate theo BR
        if (!$this->validateCreateProduct($data)) {
            throw new ErrorException('Dữ liệu không đúng định dạng');
        }
        // format data
        $formatedData= [
            "product_name"=> $data['product_name'],
            "description"=> $data['description'],
            "images"=> $data['images'],
            "regular_price"=> floatval($data['regular_price']),
            "sale_price"=> floatval($data['sale_price']),
            "brand_id"=> 1,
            "category_id"=> 2
        ];
        // gửi cho model phần data vừa format.
        $result = $this->productModel->create($formatedData);
        // nhận kết quả từ model và xử lý response
        if (!$result) {
            // ghi lỗi vào log trên server     
            throw new ErrorException('Có lỗi trong quá trình tạo bản ghi, vui lòng thử lại sau');
        }
        // tạo ra request header
        header('Location: /products'); // chưa request được /products
        exit;
    }

    public function create(): void
    {
        $this->render('products/create');
    }

    private function validateCreateProduct(array $data): bool
    {
        // tên sản phẩm không rỗng sau trim()
        if (!isset($data['product_name']) || strlen(trim($data['product_name'])) == 0) {
            return false;
        }
        if (!isset($data['regular_price']) || !isset($data['sale_price']) ||  floatval($data['regular_price']) < 0 || floatval($data['sale_price']) < 0) {
            return false;
        }
        return true;
    }

    // Helper: render View + inject dữ liệu bằng extract()
    private function render(string $view, array $data = []): void
    {
        extract($data);   // ['products' => [...]]  →  biến $products
        require __DIR__ . "/../Views/{$view}.php";
    }
}
