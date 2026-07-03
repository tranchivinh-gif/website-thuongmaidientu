<?php
$orderid = $_POST["orderid"];
$productid = $_POST["productid"];
?>

<form action="" method="POST">
    <input type="hidden" name="orderid" value="<?php echo  $orderid; ?>">
    <input type="hidden" name="productid" value="<?php echo $productid; ?>">

    <table class="product-manager">
        <tr>
            <td>Mã yêu cầu</td>
            <td>Tên khách hàng</td>
            <td>Số điện thoại</td>
            <td>Loại yêu cầu</td>
            <td>Nội dung phản hồi</td>
            <td>Ảnh đính kèm</td>
            <td>Hành động</td>
        </tr>
        <?php
        renderCustomerRequestByOrderID($orderid, $productid);
        ?>
    </table>
</form>