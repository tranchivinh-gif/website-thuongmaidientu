<?php

/** @var array $userorderdetails */
?>

<?php if (!empty($messageUpdate)): ?>
    <script>
        alert("<?= htmlspecialchars($messageUpdate) ?>");
    </script>
<?php endif; ?>


<table class="product-manager">
    <tr>
        <th>Mã đơn</th>
        <th>Sản phẩm</th>
        <th>Số lượng</th>
        <th>Đơn giá</th>
        <th>Giảm giá</th>
        <th>Tổng tiền(đã giảm)</th>
        <th>Trạng thái thanh toán</th>
        <th>Trạng thái</th>
    </tr>

    <?php if (!empty($message)): ?>

        <tr>
            <td colspan="6"><?= htmlspecialchars($message) ?></td>
        </tr>

    <?php else: ?>

        <?php foreach ($userorderdetails as $item): ?>

            <tr>

                <td><?= $item["OrderID"] ?></td>

                <td><?= htmlspecialchars($item["ProductName"]) ?></td>

                <td><?= $item["Quantity"] ?></td>

                <td><?= number_format($item["UnitPrice"], 0, ",", ".") ?> VNĐ</td>

                <td><?= number_format($item["Discount"], 0, ",", ".") ?> VNĐ</td>

                <td><?= number_format($item["Quantity"] * $item["Discount"], 0, ",", ".") ?> VNĐ</td>

                <td>
                    <?= $item["StatusPayment"] == "pending" ? "Chưa thanh toán" : "Đã thanh toán" ?>
                </td>

                <td>

                    <?php if ($item["Status"] == "requested"): ?>

                        <form action="/manage-orders/request" method="POST">

                            <input type="hidden" name="orderid" value="<?= $item["OrderID"] ?>">
                            <input type="hidden" name="productid" value="<?= $item["ProductID"] ?>">
                            <input type="hidden" name="oldStatus" value="<?= $item["Status"] ?>">

                            <button type="submit">
                                Xử lý yêu cầu
                            </button>

                        </form>

                    <?php else: ?>

                        <form action="/manage-orders/change-status/<?= $item["OrderID"] ?>" method="POST">

                            <input type="hidden" name="orderid" value="<?= $item["OrderID"] ?>">
                            <input type="hidden" name="productid" value="<?= $item["ProductID"] ?>">
                            <input type="hidden" name="oldStatus" value="<?= $item["Status"] ?>">

                            <select name="status" <?= in_array($item["Status"], ["unreturn", "completed"]) ? "disabled" : "" ?>
                                onchange="if(confirm('Xác nhận đổi trạng thái?')) this.form.submit(); else location.reload();">

                                <option value="pending" disabled <?= $item["Status"] == "pending" ? "selected" : "" ?>>
                                    Chờ xử lý
                                </option>

                                <option value="shipping"
                                    <?= in_array($item["Status"], ["cancel", "return", "unreturn", "requested"]) ? "disabled" : "" ?>
                                    <?= $item["Status"] == "shipping" ? "selected" : "" ?>>
                                    Giao hàng
                                </option>

                                <option value="return"
                                    <?= in_array($item["Status"], ["cancel", "unreturn", "completed", "pending", "shipping"]) ? "disabled" : "" ?>
                                    <?= $item["Status"] == "return" ? "selected" : "" ?>>
                                    Đang hoàn hàng
                                </option>

                                <option value="completed"
                                    <?= in_array($item["Status"], ["cancel", "completed", "pending", "shipping"]) ? "disabled" : "" ?>
                                    <?= $item["Status"] == "completed" ? "selected" : "" ?>>
                                    Hoàn thành
                                </option>

                                <option value="cancel" disabled <?= $item["Status"] == "cancel" ? "selected" : "" ?>>
                                    Đã hủy
                                </option>

                            </select>

                        </form>

                    <?php endif; ?>

                </td>

            </tr>

        <?php endforeach; ?>

    <?php endif; ?>

</table>