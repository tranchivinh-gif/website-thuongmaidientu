<?php

/** @var array $product */
?>

<div class="product-detail">

    <div class="product-image">
        <img src="/public/img/products/<?= $product["Image"] ?>" alt="<?= $product["ProductName"] ?>">
    </div>

    <div class="product-info">

        <h2><?= $product["ProductName"] ?></h2>

        <hr>

        <p class="price">
            <?= number_format($product["Discount"]) ?> VNĐ
        </p>

        <p>
            Giá gốc:
            <del><?= number_format($product["Price"]) ?> VNĐ</del>
        </p>

        <p>
            Danh mục: <?= $product["CategoryName"] ?>
        </p>

        <hr>

        <p>
            Cửa hàng: <?= $product["ShopName"] ?>
        </p>

        <p>
            <a href="/shops/<?= $product["ShopID"] ?>" class="tag-a">
                <img class="logo-img"
                    src="/public/img/shop/<?= !empty($product["Logo"]) ? $product["Logo"] : 'default.jpg' ?>"
                    alt="<?= $product["ShopName"] ?>" style="width:80px;height:auto;">
            </a>
        </p>

        <hr>

        <div class="description">
            Mô tả sản phẩm:
            <?= nl2br($product["ProductDescription"]) ?>
        </div>

        <hr>

        <form action="/cart/add/<?= $product['ProductID'] ?>" method="POST">

            <div class="quantity">
                <label for="quantity">Số lượng:</label>

                <input type="number" name="quantity" value="1" min="1" max="<?= $product['Stock'] ?>">
            </div>

            <div class="actions">

                <a href="/" class="btn">
                    Quay lại
                </a>

                <button type="submit" class="btn btn-primary">
                    Thêm vào giỏ hàng
                </button>

            </div>

        </form>

    </div>

</div>