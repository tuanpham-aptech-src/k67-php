<?php
namespace App\Database\Migrations;

use App\Database\Database;

/**
 * Cột products.category_id đã tồn tại từ p1 (INT NULL). Migration này
 * CHỈ thêm ràng buộc khoá ngoại — không add/drop column.
 */
class AddCategoryForeignKeyToProductsTable
{
    public function up(): void
    {
        // Link category_id → categories(id).
        // Xoá category → set NULL cho các product thuộc nó (thay vì xoá theo).
        Database::getConnection()->exec("
            ALTER TABLE products
            ADD CONSTRAINT fk_products_category
            FOREIGN KEY (category_id) REFERENCES categories(id)
            ON DELETE SET NULL
        ");
    }

    public function down(): void
    {
        // Chỉ drop FK — KHÔNG drop column (cột thuộc migration cũ ở p1)
        Database::getConnection()->exec("
            ALTER TABLE products DROP FOREIGN KEY fk_products_category
        ");
    }
}