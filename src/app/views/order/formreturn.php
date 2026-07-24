<?php

/** @var int $orderid */
/** @var int $productid */
/** @var string $status */
/** @var string $oldStatus */
?>
<form action="/my-orders/change-status/returnConfirm" method="POST" enctype="multipart/form-data">
    <table>
        <input type="hidden" name="orderid" value="<?= $orderid ?>">
        <input type="hidden" name="productid" value="<?= $productid ?>">
        <input type="hidden" name="status" value="<?= $status ?>">
        <input type="hidden" name="oldStatus" value="<?= $oldStatus ?>">
        <tr>
            <td>Lý do trả hàng</td>
            <td><textarea name="txtcontent" required></textarea></td>
        </tr>
        <tr>
            <td>Hình ảnh minh chứng</td>
            <td><input type="file" name="txtimg" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button name="btnreturn">Gửi yêu cầu</button></td>
        </tr>
    </table>
</form>