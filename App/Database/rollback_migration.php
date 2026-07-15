<?php 
namespace App\Database;

require_once __DIR__ . '/../../vendor/autoload.php';
use App\Database\Migrations\CreateProductTable;
use App\Database\Migrations\CreateCategoriesTable;
use App\Database\Migrations\AddCategoryForeignKeyToProductsTable;

// tạo bảng product

(new AddCategoryForeignKeyToProductsTable())->down();
(new CreateCategoriesTable())->down();
(new CreateProductTable())->down();