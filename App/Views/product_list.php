<?php
// Views/product_list.php — chỉ hiển thị, dữ liệu nhận từ Controller qua biến $products
?>
<h1>Danh sách sản phẩm</h1>
<ul>
<?php foreach ($products as $product): ?>
    <li>
        <a href="/k67-php/?id=<?= $product->id ?>">
            <?= htmlspecialchars($product->name) ?>
        </a>
        — <?= number_format($product->getDiscountedPrice()) ?>đ
    </li>
<?php endforeach; ?>
</ul>