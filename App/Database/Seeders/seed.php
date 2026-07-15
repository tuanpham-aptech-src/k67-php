<?php
namespace App\Database\Seeders;
require_once __DIR__ . '/../../../vendor/autoload.php';
use App\Database\Seeders\ProductSeeder;
use App\Database\Seeders\BrandSeeder;
use App\Database\Seeders\CategorySeeder;

(new BrandSeeder())->run();
(new CategorySeeder())->run();
(new ProductSeeder())->run();