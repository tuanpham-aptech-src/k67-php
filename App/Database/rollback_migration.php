<?php 
namespace App\Database;

require_once __DIR__ . '/../../vendor/autoload.php';
use App\Database\Migrations\CreateProductTable;

// tạo bảng product

(new CreateProductTable())->rollback();