<?php

/** @var array $shopdetail */
/** @var string|null $message */

?>

<?php if (!empty($message)): ?>

    <p><?= htmlspecialchars($message) ?></p>

<?php else: ?>

    <div class="shop-detail">

        <div class="shop-logo">
            <img class="logo-img"
                src="/public/img/shop/<?= !empty($shopdetail["Logo"]) ? $shopdetail["Logo"] : "default.jpg" ?>"
                alt="<?= htmlspecialchars($shopdetail["ShopName"]) ?>">
        </div>

        <div class="shop-info">

            <h2><?= htmlspecialchars($shopdetail["ShopName"]) ?></h2>

            <hr>

            <p>
                <strong>Chủ cửa hàng:</strong>
                <?= $shopdetail["UserName"] ?>
            </p>

            <p>
                <strong>Trạng thái:</strong>
                <?= $shopdetail["Status"] ? "Đang hoạt động" : "Ngừng hoạt động" ?>
            </p>

            <hr>

            <div class="description">
                <strong>Mô tả cửa hàng:</strong><br>
                <?= nl2br(htmlspecialchars($shopdetail["Description"])) ?>
            </div>

            <hr>
        </div>

    </div>

<?php endif; ?>