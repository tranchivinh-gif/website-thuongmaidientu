<?php

class OrderHelper
{
    // hàm render nút dựa vào trạng thái của các chi tiết đơn hàng
    public static function renderOrderDetailAction($status, $orderid, $productid, $quality, $UnitPrice)
    {
        switch ($status) {

            case "cancel":
                return '
            <button disabled>
                Đã hủy
            </button>';

            case "pending":
                return '
            <form method="POST">
                <input type="hidden" name="orderid" value="' . $orderid . '">
                <input type="hidden" name="productid" value="' . $productid . '">
                <input type="hidden" name="quality" value="' . $quality . '">
                <input type="hidden" name="status" value="cancel">

                <button type="submit">
                    Hủy
                </button>
            </form>';

            case "shipping":
                return '
            <form method="POST" style="display:inline">
                <input type="hidden" name="orderid" value="' . $orderid . '">
                <input type="hidden" name="productid" value="' . $productid . '">
                <input type="hidden" name="status" value="completed">

                <button type="submit" onclick="return confirm(\'Sau khi xác nhận, bạn sẽ không thể hoàn hàng nữa! Đồng ý chứ?\')">
                    Đã nhận
                </button>
            </form>

            <form method="POST" style="display:inline">
                <input type="hidden" name="orderid" value="' . $orderid . '">
                <input type="hidden" name="productid" value="' . $productid . '">
                <input type="hidden" name="status" value="return">

                <button type="submit">
                    Hoàn hàng
                </button>
            </form>';

            case "return":
                return '
            <button disabled>
                Đang hoàn hàng
            </button>';

            case "unreturn":
                return '
            <button disabled>
                Yêu cầu bị từ chối
            </button>';

            case "requested":
                return '
            <button disabled>
                Đang duyệt yêu cầu
            </button>';

            case "completed":
                return '
            <button disabled>
                Hoàn thành
            </button>';

            default:
                return "-";
        }
    }
}
