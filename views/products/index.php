<?php

require_once __DIR__ . '/../../vendor/autoload.php';
use App\Controllers\ProductController;

$productController = new ProductController();

$productController->index();
// Dùng MVC hiển thị danh sách sản phẩm ra view