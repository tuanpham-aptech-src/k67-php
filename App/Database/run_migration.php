<?php 
namespace App\Database;

require_once __DIR__ . '/../../vendor/autoload.php';
use App\Database\Migrations\CreateProductsTable;
use App\Database\Migrations\CreateCategoriesTable;
use App\Database\Migrations\AddCategoryForeignKeyToProductsTable;
use App\Database\Migrations\CreateBrandsTable;
use App\Database\Migrations\AddBrandForeignKeyToProductsTable;

// TODO: Tạo bảng migration để lưu tên các file migration đã chạy
// mỗi khi chạy lại file này sẽ kiểm tra xem những file nào đã chạy thì skip


(new CreateProductsTable())->up();
(new CreateCategoriesTable())->up();
(new AddCategoryForeignKeyToProductsTable())->up();
(new CreateBrandsTable())->up();
(new AddBrandForeignKeyToProductsTable())->up();