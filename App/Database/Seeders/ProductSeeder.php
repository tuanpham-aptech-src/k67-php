<?php

namespace App\Database\Seeders;

use App\Models\ProductModel;

class ProductSeeder
{
    public function run(): void
    {
        $model = new ProductModel();
        // truncate toàn bộ db trước
$model->truncate();
        foreach ($this->data() as $product) {
            $model->create($product);
        }

        echo "Đã seed " . count($this->data()) . " sản phẩm.\n";
    }

    /** @return array<int, array<string, mixed>> */
    private function data(): array
    {
        return [
            $this->row('iPhone 15 Pro',        'Chip A17 Pro, camera 48MP',       28990000, 27490000, 1, 1),
            $this->row('Galaxy S24 Ultra',     'S Pen, camera 200MP',             26990000, 25490000, 2, 1),
            $this->row('Xiaomi 14 Pro',        'Leica, Snapdragon 8 Gen 3',       22990000, 21490000, 3, 1),
            $this->row('Oppo Find X7 Ultra',   'Camera Hasselblad',               24990000, 23990000, 4, 1),
            $this->row('MacBook Pro 14 M3',    'Apple M3, RAM 16GB, SSD 512GB',   45990000, 43990000, 1, 2),
            $this->row('Dell XPS 15 9530',     'i7-13700H, RAM 32GB, RTX 4060',   52990000, 49990000, 5, 2),
            $this->row('ASUS ROG Strix G16',   'i9, RTX 4070, RAM 32GB',          42990000, 39990000, 6, 2),
            $this->row('ThinkPad X1 Carbon',   'Ultrabook, i7, RAM 16GB',         38990000, 36990000, 7, 2),
            $this->row('iPad Air M2 11 inch',  'Chip M2, Liquid Retina',          16990000, 15990000, 1, 3),
            $this->row('Galaxy Tab S9',        'AMOLED 11 inch, kèm S Pen',       19990000, 18490000, 2, 3),
            $this->row('Apple Watch Series 9', 'Chip S9, cảm biến nhịp tim',      10990000, 9990000,  1, 4),
            $this->row('Galaxy Watch 6',       'Viền xoay, đo huyết áp',          8990000,  7990000,  2, 4),
            $this->row('Sony WH-1000XM5',      'Chống ồn hàng đầu, pin 30h',      8490000,  7490000,  8, 5),
            $this->row('AirPods Pro 2',        'Chống ồn, âm thanh không gian',   6490000,  5990000,  1, 5),
            $this->row('Logitech MX Master 3S', 'Chuột không dây, 8000 DPI',       2790000,  2490000,  9, 5),

            // Câu dưới sẽ xóa bảng products nếu không normalize
            // $this->row('Logitech MX Master 3S', 'Chuột không dây, 8000 DPI',       2790000,  2490000,  9, '5);DROP TABLE products;')
        ];
    }
    private function row(
        string $name,
        string $description,
        int $regularPrice,
        int $salePrice,
        int $brandId,
        int|string $categoryId,
    ): array {
        return [
            'product_name'  => $name,
            'description'   => $description,
            'images'        => strtolower(str_replace(' ', '-', $name)) . '.jpg',
            'regular_price' => $regularPrice,
            'sale_price'    => $salePrice,
            'brand_id'      => $brandId,
            'category_id'   => $categoryId
        ];
    }
}