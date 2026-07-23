<?php

/** @var array $categories */
?>

<?php if (!empty($message)): ?>
    <script>
        alert("<?= htmlspecialchars($message) ?>");
    </script>
<?php endif; ?>

<form action="/manage-products/add" method="POST" enctype="multipart/form-data" onsubmit="return validatePrice()">
    <table>
        <tr>
            <td>Loại sản phẩm</td>
            <td>
                <select name="categoryId" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category["CategoryID"] ?>">
                            <?= htmlspecialchars($category["CategoryName"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>

        <tr>
            <td>Tên sản phẩm</td>
            <td><input type="text" name="productName" required></td>
        </tr>

        <tr>
            <td>Giá gốc</td>
            <td><input type="number" name="price" min="1000" required></td>
        </tr>

        <tr>
            <td>Giá bán</td>
            <td><input type="number" name="discount" min="1000"></td>
        </tr>

        <tr>
            <td>Mô tả</td>
            <td><textarea name="description"></textarea></td>
        </tr>

        <tr>
            <td>Hình ảnh</td>
            <td><input type="file" name="image" required></td>
        </tr>

        <tr>
            <td>Số lượng tồn</td>
            <td><input type="number" name="stock" min="1" required></td>
        </tr>

        <tr>
            <td>Trạng thái</td>
            <td>
                <label>
                    <input type="radio" name="status" value="1" checked>
                    Đang bán
                </label>

                <label>
                    <input type="radio" name="status" value="0">
                    Ngừng bán
                </label>
            </td>
        </tr>

        <tr>
            <td></td>
            <td>
                <button type="submit">Thêm</button>
                <button type="reset">Nhập lại</button>
            </td>
        </tr>
    </table>

</form>