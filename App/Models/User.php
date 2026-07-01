<?php
namespace App\Models;
// Models/Product.php — Model thuần: chỉ dữ liệu + logic, KHÔNG in HTML
class User 
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
    ) {}

    // Giả lập DB — trong thực tế method này sẽ query mysqli/PDO
    public static function all(): array
    { 
        // trả ra danh sách dữ liệu
        return [
            new User(1, 'Tuấn', 'tuan@example.com'),
            new User(2, 'An',  'an@example.com'),
            new User(3, 'Bình', 'binh@example.com'),
        ];
    }
}