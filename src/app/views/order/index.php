<?php if (!empty($messageUpdate)): ?>
<script>
alert("<?= htmlspecialchars($messageUpdate) ?>");
</script>
<?php endif; ?>

<?php if (!empty($errorRequest)): ?>
<script>
alert("<?= htmlspecialchars($errorRequest) ?>");
</script>
<?php endif; ?>

<?php if (!empty($messageRequest)): ?>
<script>
alert("<?= htmlspecialchars($messageRequest) ?>");
</script>
<?php endif; ?>

<table class="product-manager">
    <tr>
        <th>Sản phẩm</th>
        <th>Số lượng</th>
        <th>Đơn giá</th>
        <th>Tổng tiền</th>
        <th>Trạng thái</th>
        <th>Thao tác</th>
    </tr>

    <?php if (!empty($userorderdetails)) : ?>
    <?php foreach ($userorderdetails as $orderdetail) : ?>
    <tr>
        <td>
            <img src="<?= "./../../../public/img/products/" . htmlspecialchars($orderdetail["Image"]) ?>" width="60"
                alt="">
            <br>
            <?= htmlspecialchars($orderdetail["ProductName"]) ?>
        </td>

        <td><?= $orderdetail["Quantity"] ?></td>

        <td><?= number_format($orderdetail["Discount"], 0, ',', '.') ?> VNĐ</td>

        <td><?= number_format($orderdetail["Total"], 0, ',', '.') ?> VNĐ</td>

        <td>
            <?= OrderHelper::renderOrderDetailStatus($orderdetail["Status"]) ?>
        </td>

        <td>
            <?=
                    OrderHelper::renderOrderDetailAction(
                        $orderdetail["Status"],
                        $orderdetail["OrderID"],
                        $orderdetail["ProductID"],
                        $orderdetail["Quantity"],
                        $orderdetail["UnitPrice"]
                    );
                    ?>
        </td>
    </tr>
    <?php endforeach; ?>

    <?php else : ?>
    <tr>
        <td colspan="6">
            <?= $error ?? "Không có đơn hàng." ?>
        </td>
    </tr>
    <?php endif; ?>
</table>