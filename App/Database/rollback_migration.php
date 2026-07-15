<?php 
namespace App\Database;

require_once __DIR__ . '/../../vendor/autoload.php';
use App\Database\Migrations\CreateProductsTable;
use App\Database\Migrations\CreateCategoriesTable;
use App\Database\Migrations\AddCategoryForeignKeyToProductsTable;

// tạo bảng product

(new AddCategoryForeignKeyToProductsTable())->down();
(new CreateCategoriesTable())->down();
(new CreateProductsTable())->down();