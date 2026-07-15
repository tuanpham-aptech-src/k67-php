<?php

namespace App\Models;

use App\Database\Database;
use PDO;

class CategoryModel
{
    private PDO $conn;

    protected string $table      = 'categories';
    protected string $primaryKey = 'id';

    /** @var list<string> */
    protected array $fillable = ['name', 'slug'];

    /** Data của 1 record khi instance được hydrate qua find()/read(). */
    protected array $attributes = [];

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    /** Factory tĩnh: đóng gói 1 row (mảng) từ DB thành instance ngậm data. */
    public static function hydrate(array $row): static
    {
        $obj = new static();
        $obj->attributes = $row;
        return $obj;
    }

    /** Trả về instance đã hydrate hoặc null — không phải mảng như p4 nữa. */
    public function find(int $id): ?static
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : static::hydrate($row);
    }

    /** @return array<int, static> */
    public function read(): array
    {
        $rows = $this->conn->query("SELECT * FROM {$this->table}")->fetchAll();
        return array_map(fn(array $row): static => static::hydrate($row), $rows);
    }

    public function create(array $data): bool
    {
        $data = $this->mutate($data);
        $data = array_intersect_key($data, array_flip($this->fillable));
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (name, slug) VALUES (:name, :slug)"
        );
        return $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $data['slug'],
        ]);
    }

    /**
     * Magic getter — cho phép truy cập field như property: $category->name.
     * Đây chính là cách Eloquent expose attributes.
     */
    public function __get(string $key): mixed
    {
        return $this->attributes[$key] ?? null;
    }
    // Xoá bản ghi
    public function truncate(): bool
    {
        $sql = "TRUNCATE TABLE {$this->table}";
        return $this->conn->exec($sql) > 0;
    }

    /**
     * Relation hasMany — mỗi Category có nhiều Products.
     * Không tham số: tự đọc id của chính category instance.
     * Trả về mảng các ProductModel instance (rỗng nếu chưa có product nào).
     *
     * @return array<int, ProductModel>
     */
    public function products(): array
    {
        $id = $this->attributes[$this->primaryKey] ?? null;
        if ($id === null) {
            return [];  // instance chưa được hydrate — chưa có id
        }

        $stmt = $this->conn->prepare(
            "SELECT * FROM products WHERE category_id = :cat ORDER BY id DESC"
        );
        $stmt->execute([':cat' => (int) $id]);

        // hydrate() là static, gọi thẳng qua tên class — mỗi row thành 1 ProductModel
        return array_map(
            fn(array $row): ProductModel => ProductModel::hydrate($row),
            $stmt->fetchAll()
        );
    }


    /**
     * Chuẩn hoá $data trước khi ghi DB.
     * Gọi ở đầu create() và update().
     */
    protected function mutate(array $data): array
    {
        // Trim khoảng trắng thừa cho 'name'
        if (isset($data['name'])) {
            $data['name'] = trim($data['name']);
        }
        return $data;
    }

   
}
