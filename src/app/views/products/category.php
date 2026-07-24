<?php

/** @var array $categories */
?>
<div class="category-menu">
    <h3>Danh mục</h3>

    <ul>
        <?php foreach ($categories as $category): ?>
            <li>
                <a href="/products/category/<?= $category["CategoryID"] ?>">
                    <?= htmlspecialchars($category["CategoryName"]) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>