<?php

use App\Models\ProductModel;
use App\Models\CategoryModel;
// dùng PHPDOC để khai báo kiểu dữ liệu

// $createData = [
//   "name"=> "     Đồng hồ 2     ",
//   "slug"=> "dong-ho-2"
// ];
// (new CategoryModel())->create($createData);
/** @var ProductModel[] $products */
// $categories = (new CategoryModel())->read();

// foreach ($categories as $category) {
//   echo "<h1>Danh mục sản phẩm: {$category->name}</h1>";
//   foreach ($category->products() as $productD) {
//     echo "<p>{$productD->product_name}<p>";
//   }
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Danh sách sản phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
  <?php include_once  __DIR__ . "/../../../layout/header.php" ?>
  <div class="container py-5">
    <h3>Danh sách sản phẩm</h3>
    <div>
      <a href="/products/create" class="btn btn-success d-block ms-auto">Thêm sản phẩm mới</a>
      <!-- TODO: Redirect sang route /product/create để tạo sản phẩm từ form.  -->
    </div>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Tên</th>
          <th scope="col">Danh mục</th>
          <th scope="col">Thương hiệu</th>
          <th scope="col">Giá</th>
          <th scope="col">Giá Sale</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $product) { ?>
          <!-- $product là 1 object, cụ thể là 1 instance của ProductModel
        đại diện cho 1 object được fill ( hydrate() ) bằng data raw từ db 
        -->
          <tr>
            <th scope="row"><?= $product->id ?></th>
            <td><a href="/products/<?= $product->id ?>"><?= $product->product_name ?></a></td>
            <td><?= $product->category()?->name ?? '<em>Chưa có</em>' ?>
            </td>
            <td><?= $product->brand()?->name ?? '<em>Chưa có</em>' ?>
            </td>
            <td><?= $product->price_formatted ?></td>
            <td><?= $product->sale_price ?> </td>
          </tr>
        <?php  } ?>
      </tbody>
    </table>

  </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>