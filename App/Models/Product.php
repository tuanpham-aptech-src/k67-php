<?php
namespace App\Models;
// Models/Product.php — Model thuần: chỉ dữ liệu + logic, KHÔNG in HTML
class Product // products
{
    public function __construct(
        public int $id,
        public string $name,
        private float $price,
    ) {}

    // Giả lập DB — trong thực tế method này sẽ query mysqli/PDO
    public static function all(): array
    { 
        // trả ra danh sách dữ liệu
        return [
            new Product(1, 'Laptop', 1500),
            new Product(2, 'Phone',  800),
            new Product(3, 'Tablet', 600),
        ];
    }

    public static function find(int $id): ?Product
    { // tìm kiếm data
        $products = self::all(); // luôn tạo lại vì chưa có db để lưu
        foreach ($products as $p) {
            if ($p->id === $id) return $p;
        }
        return null;
    }

    // Logic nghiệp vụ — thuộc về Model, không phải View
    public function getDiscountedPrice(): float
    {
        return $this->price > 1000 ? $this->price * 0.9 : $this->price;
    }

    public function getOriginPrice():float 
    {
        return $this->price;
    }
}