<?php

/** @var array $productdetail */
/** @var array $categories */
/** @var string $message */

?>

<?php if (!empty($message)) : ?>
    <p><?= $message ?></p>
<?php endif; ?>

<div style="display:flex; gap:30px">

    <form action="/manage-products/edit/<?= $productdetail["ProductID"] ?>" method="POST" enctype="multipart/form-data"
        onsubmit="return validatePrice()">
        <input type="hidden" name="oldimage" value="<?= $productdetail["Image"] ?>">
        <table>
            <tr>
                <td>Loại sản phẩm</td>
                <td>
                    <select name="categoryid" required>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?= $category["CategoryID"] ?>"
                                <?= $category["CategoryID"] == $productdetail["CategoryID"] ? "selected" : "" ?>>
                                <?= htmlspecialchars($category["CategoryName"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Tên sản phẩm</td>
                <td>
                    <input type="text" name="productname" value="<?= htmlspecialchars($productdetail["ProductName"]) ?>"
                        required>
                </td>
            </tr>

            <tr>
                <td>Giá</td>
                <td>
                    <input type="number" name="price" value="<?= (int)$productdetail["Price"] ?>" required>
                </td>
            </tr>

            <tr>
                <td>Giá bán</td>
                <td>
                    <input type="number" name="discount" value="<?= (int)$productdetail["Discount"] ?>" required>
                </td>
            </tr>

            <tr>
                <td>Mô tả</td>
                <td>
                    <textarea name="description"><?= htmlspecialchars($productdetail["Description"]) ?></textarea>
                </td>
            </tr>

            <tr>
                <td>Hình ảnh</td>
                <td>
                    <input type="file" name="image">
                </td>
            </tr>

            <tr>
                <td>Số lượng tồn</td>
                <td>
                    <input type="number" name="stock" value="<?= $productdetail["Stock"] ?>" required>
                </td>
            </tr>

            <tr>
                <td>Trạng thái</td>
                <td>
                    <input type="radio" name="status" value="1" <?= $productdetail["Status"] == 1 ? "checked" : "" ?>>
                    Hoạt động

                    <input type="radio" name="status" value="0" <?= $productdetail["Status"] == 0 ? "checked" : "" ?>>
                    Ngừng bán
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit" onclick="return confirm('Bạn muốn sửa sản phẩm này?')">
                        Sửa
                    </button>

                    <button type="reset">Nhập lại</button>
                </td>
            </tr>
        </table>

    </form>

    <img style="width:180px;height:180px;object-fit:cover" src="/public/img/products/<?= $productdetail["Image"] ?>"
        alt="">

</div>