<?php 
namespace App\Database;

require_once __DIR__ . '/../../vendor/autoload.php';
use App\Database\Migrations\CreateProductTable;
use App\Database\Migrations\CreateCategoriesTable;
use App\Database\Migrations\AddCategoryForeignKeyToProductsTable;

// tạo bảng product
// $productMigration = new CreateProductTable();
// $productMigration->run();
// short-hand
(new CreateProductTable())->up();
(new CreateCategoriesTable())->up();
(new AddCategoryForeignKeyToProductsTable())->up();