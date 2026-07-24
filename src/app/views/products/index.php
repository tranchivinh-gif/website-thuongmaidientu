<?php if (!empty($products)): ?>

    <div class="product-grid">
        <?php foreach ($products as $p): ?>

            <?php
            // Không hiển thị sản phẩm ngừng bán
            if ($p["Status"] == 0) {
                continue;
            }

            // Không hiển thị sản phẩm hết hàng
            if ($p["Stock"] == 0) {
                continue;
            }
            ?>

            <div class="product-card">
                <a href="/product/detail/<?= $p["ProductID"] ?>">

                    <img src="/public/img/products/<?= $p["Image"] ?>" alt="<?= $p["ProductID"] ?>">

                    <h3><?= $p["ProductName"] ?></h3>

                    <?php if ($p["Discount"] == 0): ?>

                        <p> Giá: <?= number_format($p["Price"], 0, ",", ".") ?>vnđ </p>

                    <?php else: ?>

                        <p> Giá: <s><?= number_format($p["Price"], 0, ",", ".") ?></s> vnđ </p>

                        <p> Giảm còn: <?= number_format($p["Discount"], 0, ",", ".") ?> vnđ </p>

                    <?php endif; ?>

                </a>
            </div>

        <?php endforeach; ?>

    </div>

<?php else: ?>

    <p>Không có sản phẩm</p>

<?php endif; ?>