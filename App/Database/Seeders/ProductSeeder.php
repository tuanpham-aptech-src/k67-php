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
            // Thời trang (1)
            $this->row('Nike Air Force 1', 'Giày sneaker cổ thấp kinh điển', 3200000, 2890000, 5, 1),
            $this->row('Nike Dri-FIT T-Shirt', 'Áo thể thao thấm hút mồ hôi', 890000, 790000, 5, 1),

            // Điện thoại & Máy tính bảng (2)
            $this->row('iPhone 15 Pro', 'Chip A17 Pro, camera 48MP', 28990000, 27490000, 1, 2),
            $this->row('Galaxy S24 Ultra', 'S Pen, camera 200MP', 26990000, 25490000, 2, 2),
            $this->row('Xiaomi 14 Ultra', 'Camera Leica, Snapdragon 8 Gen 3', 24990000, 23490000, 3, 2),

            // Laptop & Máy tính (3)
            $this->row('MacBook Air M3', 'Chip M3, RAM 16GB, SSD 512GB', 32990000, 31490000, 1, 3),
            $this->row('Samsung Galaxy Book4', 'Intel Core Ultra 7, SSD 512GB', 28990000, 26990000, 2, 3),

            // Điện tử (4)
            $this->row('Sony Bravia 55 Inch 4K', 'Google TV, HDR10, Dolby Vision', 18990000, 17490000, 4, 4),
            $this->row('Sony WH-1000XM5', 'Tai nghe chống ồn chủ động', 8490000, 7490000, 4, 4),

            // Gia dụng (5)
            $this->row('Samsung Air Purifier AX60', 'Máy lọc không khí cho phòng lớn', 7990000, 7290000, 2, 5),

            // Sức khỏe & Làm đẹp (6)
            $this->row('Xiaomi Electric Toothbrush T700', 'Bàn chải điện thông minh', 1590000, 1390000, 3, 6),

            // Mẹ & Bé (7)
            $this->row('Samsung Baby Camera', 'Camera giám sát trẻ em Full HD', 2990000, 2690000, 2, 7),

            // Nhà cửa & Đời sống (8)
            $this->row('Xiaomi Smart Standing Fan 2', 'Quạt thông minh điều khiển qua app', 2490000, 2190000, 3, 8),

            // Thể thao & Dã ngoại (9)
            $this->row('Nike Training Backpack', 'Ba lô thể thao chống nước', 1490000, 1290000, 5, 9),

            // Sách & Văn phòng phẩm (10)
            $this->row('Sony Digital Voice Recorder', 'Máy ghi âm phục vụ học tập và công việc', 2490000, 2190000, 4, 10),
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
