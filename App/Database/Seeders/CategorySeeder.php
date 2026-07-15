<?php

namespace App\Database\Seeders;

use App\Models\CategoryModel;

class CategorySeeder
{
    public function run(): void
    {
        $model = new CategoryModel();
        $model->delete();
        foreach ($this->data() as $product) {
            $model->create($product);
        }

        echo "Đã seed " . count($this->data()) . " danh mục.\n";
    }

    /** @return array<int, array<string, mixed>> */
    private function data(): array
{
    return [
        $this->row('Thời trang', 'thoi-trang'),
        $this->row('Điện thoại & Máy tính bảng', 'dien-thoai-may-tinh-bang'),
        $this->row('Laptop & Máy tính', 'laptop-may-tinh'),
        $this->row('Điện tử', 'dien-tu'),
        $this->row('Gia dụng', 'gia-dung'),
        $this->row('Sức khỏe & Làm đẹp', 'suc-khoe-lam-dep'),
        $this->row('Mẹ & Bé', 'me-va-be'),
        $this->row('Nhà cửa & Đời sống', 'nha-cua-doi-song'),
        $this->row('Thể thao & Dã ngoại', 'the-thao-da-ngoai'),
        $this->row('Sách & Văn phòng phẩm', 'sach-van-phong-pham'),
    ];
}

    private function row(
        string $name,
        string $slug,
    ): array {
        return [
            'name'  => $name,
            'slug'   => $slug,
        ];
    }
}