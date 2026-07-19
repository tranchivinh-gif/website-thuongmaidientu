<?php if (!empty($message)): ?>
    <script>
        alert("<?= htmlspecialchars($message) ?>");
    </script>
<?php endif; ?>

<?php if (!empty($error)): ?>

    <p><?= htmlspecialchars($error) ?></p>

<?php else: ?>

    <a href="/manage-products/add">Thêm sản phẩm</a>

    <table class="product-manager">
        <tr>
            <th>Mã sản phẩm</th>
            <th>Tên</th>
            <th>Giá gốc (VNĐ)</th>
            <th>Giá bán (VNĐ)</th>
            <th>Tồn kho</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>

        <?php if (empty($products)): ?>
            <tr>
                <td colspan="7">Không có sản phẩm.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product["ProductID"] ?></td>
                    <td><?= htmlspecialchars($product["ProductName"]) ?></td>
                    <td><?= number_format($product["Price"], 0, ",", ".") ?></td>
                    <td><?= number_format($product["Discount"], 0, ",", ".") ?></td>
                    <td><?= $product["Stock"] ?></td>
                    <td><?= $product["Status"] ? "Đang bán" : "Ngừng bán" ?></td>
                    <td>
                        <a href="/manage-products/edit/<?= $product["ProductID"] ?>">Sửa</a> |
                        <a href="/manage-products/delete/<?= $product["ProductID"] ?>"
                            onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                            Xóa
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

<?php endif; ?>