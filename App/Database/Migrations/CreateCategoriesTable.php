<?php
namespace App\Database\Migrations;

use App\Database\Database;

class CreateCategoriesTable
{
    public function up(): void
    {
        Database::getConnection()->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id         INT AUTO_INCREMENT PRIMARY KEY,
                name       VARCHAR(255) NOT NULL,
                slug       VARCHAR(255) NOT NULL UNIQUE,
                created_at DATETIME     DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    public function down(): void
    {
        Database::getConnection()->exec("DROP TABLE IF EXISTS categories");
    }
}