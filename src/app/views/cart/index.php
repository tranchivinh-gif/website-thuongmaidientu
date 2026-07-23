<?php if (!empty($error)): ?>
    <script>
        alert("<?= htmlspecialchars($error) ?>");
    </script>
<?php endif; ?>

<?php if (!empty($cart)): ?>

    <form method="POST" action="/orders/place" onsubmit="return kiemTraTatCaSoLuong()">
        <input type="hidden" name="cartID" value="<?= $cart[0]["CartID"] ?>">
        <table class="product-manager">
            <tr>
                <td>Chọn</td>
                <td>Tên sản phẩm</td>
                <td>Ảnh</td>
                <td>Shop</td>
                <td>Số lượng</td>
                <td>Đơn giá</td>
            </tr>

            <?php foreach ($cart as $product): ?>
                <tr>

                    <td>
                        <input type="checkbox" class="item-check" data-id="<?= $product["ProductID"] ?>"
                            name="selected[<?= $product["ProductID"] ?>]" value="1" onchange="tinhTongTien()">
                    </td>

                    <td>
                        <a href="/product/detail/<?= $product["ProductID"] ?>">
                            <?= $product["ProductName"] ?>
                        </a>
                    </td>

                    <td>
                        <a href="/product/detail/<?= $product["ProductID"] ?>">
                            <img src="/public/img/products/<?= $product["Image"] ?>" width="60">
                        </a>
                    </td>

                    <td>
                        <a href="/shop/detail/<?= $product["ShopID"] ?>">
                            <img src="/public/img/users/<?= $product["Image"] ?>" width="60">
                        </a>
                    </td>

                    <td>
                        <input type="number" id="quantity_<?= $product["ProductID"] ?>"
                            name="quantity[<?= $product["ProductID"] ?>]" value="<?= $product["Quantity"] ?>" min="1"
                            max="<?= $product['Stock'] ?>" onchange="kiemTraSoLuong(this); tinhTongTien();">

                        <div id="err_<?= $product["ProductID"] ?>" style="color:red;"></div>
                    </td>

                    <td>
                        <input type="text" value="<?= number_format($product["Discount"]) ?> VNĐ" readonly>
                    </td>

                    <td>
                        <input type="hidden" id="price_<?= $product["ProductID"] ?>" data-price="<?= $product["Discount"] ?>"
                            name="price[<?= $product["ProductID"] ?>]" value="<?= $product["Discount"] ?>">
                    </td>

                </tr>
            <?php endforeach; ?>

            <tr style="color:red;font-weight:bold;">
                <td>
                    <input type="checkbox" id="checkAll" onchange="toggleCheckAll(this)">
                </td>

                <td colspan="3">Tổng cộng:</td>

                <td colspan="2">
                    <input type="text" id="total_price" name="totalPrice" value="0 VNĐ" readonly>
                </td>
            </tr>

            <tr>
                <td colspan="4">
                    <textarea name="txtnote" cols="30" rows="4" placeholder="Nhập ghi chú đơn hàng"></textarea>
                </td>

                <td colspan="2">
                    <input type="radio" id="cash" name="paymentMethod" value="cash" checked>
                    <label for="cash">Thanh toán khi nhận hàng</label>

                    <br>

                    <input type="radio" id="bank" name="paymentMethod" value="bank">
                    <label for="bank">Chuyển khoản</label>
                </td>
            </tr>

            <tr>
                <td colspan="6">
                    <button type="submit" name="btnorder" class="btn btn-primary">
                        Đặt hàng
                    </button>

                    <button type="submit" name="btndelete" formaction="/cart/delete" class="btn btn-danger">
                        Xóa
                    </button>
                </td>
            </tr>
        </table>
    </form>

<?php elseif (!empty($error)): ?>

    <p><?= $error ?></p>

<?php endif; ?>