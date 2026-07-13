<?php

namespace App\Models;

use App\Database\Database;
use PDO;

class ProductModel extends Entity
{

    private ?PDO $conn = null;
    public string $table = 'products';
    private string $primaryKey = 'id';
    
    /** @var list<string> */
    protected array $fillable = [
        'product_name',
        'description',
        'images',
        'regular_price',
        'sale_price',
        'brand_id',
        'category_id'
    ];

    protected bool $timestamps = true;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    // đọc toàn bộ data
    public function read()
    {
        $sqlRaw = "SELECT * from " . $this->table;
        $data =  $this->conn->query($sqlRaw)->fetchAll();
        return $data;
    }


    protected function filterFillable(array $data): array
    {
        return array_intersect_key($data, array_flip($this->fillable));
    }

    public function find(int|string $id): array|false
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Filter records theo 1 điều kiện
    public function where(string $column, int|string $value): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':value' => $value]);
        return $stmt->fetchAll();
    }

    // Đếm tổng số bản ghi
    public function count(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        return (int) $this->conn->query($sql)->fetchColumn();
    }

    // Kiểm tra bản ghi có tồn tại
    public function exists(int|string $id): bool
    {
        return $this->find($id) !== false;
    }

    // Tạo bản ghi mới (bản chưa an toàn — sẽ refactor bằng Prepared Statements ở dưới)
    public function create(array $data): bool
    {
        // 1. Chỉ giữ các cột được phép gán
        $data = $this->filterFillable($data);
        // 2. Bật $timestamps → tự set created_at
        if ($this->timestamps) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        $sql = "INSERT INTO {$this->table}
            (product_name, description, images, regular_price, sale_price, brand_id, category_id)
            VALUES
            (:product_name, :description, :images, :regular_price, :sale_price, :brand_id, :category_id)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':product_name'  => $data['product_name'],
            ':description'   => $data['description'],
            ':images'        => $data['images'],
            ':regular_price' => $data['regular_price'],
            ':sale_price'    => $data['sale_price'],
            ':brand_id'      => $data['brand_id'],
            ':category_id'   => $data['category_id'],
        ]);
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
    // Xoá bản ghi
    public function truncate(): bool
    {
        $sql = "TRUNCATE TABLE {$this->table}";
        return $this->conn->exec($sql) > 0;
    }
}
