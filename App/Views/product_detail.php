<?php
// Views/product_list.php — chỉ hiển thị, dữ liệu nhận từ Controller qua biến $products
?>
<h1>Chi tiết sản phẩm</h1>
<ul>
 <a href="/k67-php/?id=<?= $product->id ?>"><?= htmlspecialchars($product->name) ?></a>
        <p>— Giá cũ: <?= $product->getOriginPrice() ?>đ</p>
        <p>— Giá hiện tại: <?= number_format($product->getDiscountedPrice()) ?>đ</p>
</ul>