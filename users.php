<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\UserController;

$userController = new UserController();

$userController->index();

// Áp dụng mô hình MVC => tạo ra route /products trả ra danh sách sản phẩm từ database