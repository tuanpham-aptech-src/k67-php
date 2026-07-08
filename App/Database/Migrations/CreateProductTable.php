<?php

namespace App\Database\Migrations;

use App\Database\Database;
use PDO;
use PDOException;

class CreateProductTable
{
	private PDO $conn;
	public function __construct()
	{
		// gán $conn từ Database
		$this->conn = Database::getConnection();
	}
	public function run():void
	{
		try {
			$sql = "
    CREATE TABLE IF NOT EXISTS products (
			id INT AUTO_INCREMENT PRIMARY KEY,
			product_name VARCHAR(255) NOT NULL,
			description TEXT,
			images VARCHAR(255),
			regular_price DECIMAL(10, 2),
			sale_price DECIMAL(10, 2),
			brand_id INT,
			category_id INT,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

			$this->conn->exec($sql);
		} catch (PDOException $e) {
			echo "Lỗi khi tạo bảng: " . $e->getMessage();
		}
	}

	public function rollback():void
	{
		try {
			$sql = "
    DROP TABLE IF EXISTS products";
			$this->conn->exec($sql);
		} catch (PDOException $e) {
			echo "Lỗi khi tạo bảng: " . $e->getMessage();
		}
	}
}