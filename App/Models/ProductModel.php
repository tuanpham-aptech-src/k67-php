<?php

namespace App\Models;

use App\Database\Database;
use PDO;

class ProductModel
{
    
    public function __construct(
        private ?PDO $conn = null,
        public string $table = 'products'
    ) {
        $this->conn = Database::getConnection();
    }

    // đọc toàn bộ data
    public function read()
    {
        $sqlRaw = "SELECT * from " . $this->table;
        $data =  $this->conn->query($sqlRaw)->fetchAll();
        return $data;
    }

    // Tạo bản ghi mới (bản chưa an toàn — sẽ refactor bằng Prepared Statements ở dưới)
    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table}
            (product_name, description, images, regular_price, sale_price, brand_id, category_id)
            VALUES
            ('{$data['product_name']}', '{$data['description']}', '{$data['images']}',
             {$data['regular_price']}, {$data['sale_price']},
             {$data['brand_id']}, {$data['category_id']})";

        return $this->conn->exec($sql) > 0;
    }

    // Update bản ghi
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table}
    SET product_name   = '{$data['product_name']}',
        description    = '{$data['description']}',
        images         = '{$data['images']}',
        regular_price  = {$data['regular_price']},
        sale_price     = {$data['sale_price']},
        brand_id       = {$data['brand_id']},
        category_id    = {$data['category_id']}
    WHERE id = {$id}";

        return $this->conn->exec($sql) > 0;
    }

    // Xoá bản ghi
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = {$id}";
        return $this->conn->exec($sql) > 0;
    }
}