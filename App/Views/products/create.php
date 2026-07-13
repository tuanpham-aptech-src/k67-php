<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tạo mới sản phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
  <?php include_once  __DIR__ . "/../../../layout/header.php" ?>
  <div class="container py-5">
    <h3>Tạo mới sản phẩm</h3>
    
    <form method="post" action="/products/store" style="max-width: 560px; margin:auto">
      <div class="mb-3">
        <label for="product_name" class="form-label">Tên sản phẩm</label>
        <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Tên sản phẩm">
      </div>
      <div class="mb-3">
        <label for="description" class="form-label">Mô tả sản phẩm</label>
        <textarea rows="8" class="form-control" id="description" name="description" placeholder="Công dụng, thành phần ....."></textarea>
      </div>
      <div class="mb-3">
        <label for="images" class="form-label">Link ảnh</label>
        <input type="text" class="form-control" id="images" name="images" placeholder="Link ảnh">
      </div>
       <div class="mb-3">
        <label for="regular_price" class="form-label">Giá gốc</label>
        <input type="number" class="form-control" id="regular_price" name="regular_price" placeholder="Giá gốc">
      </div>
      <div class="mb-3">
        <label for="sale_price" class="form-label">Giá khuyến mãi</label>
        <input type="number" class="form-control" id="sale_price" name="sale_price" placeholder="Giá khuyến mãi">
      </div>
      <button type="submit" class="btn btn-primary">Tạo mới</button>
    </form>

  </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>