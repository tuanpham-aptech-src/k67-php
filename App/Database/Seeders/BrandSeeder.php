<?php

namespace App\Database\Seeders;

use App\Models\BrandModel;

class BrandSeeder
{
    public function run(): void
    {
        $model = new BrandModel();
        // truncate toàn bộ db trước
        $model->truncate();
        foreach ($this->data() as $product) {
            $model->create($product);
        }

        echo "Đã seed " . count($this->data()) . " thương hiệu.\n";
    }

    /** @return array<int, array<string, mixed>> */
  private function data(): array
{
    return [
        $this->row('Apple', 'apple'),
        $this->row('Samsung', 'samsung'),
        $this->row('Xiaomi', 'xiaomi'),
        $this->row('Sony', 'sony'),
        $this->row('Nike', 'nike'),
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