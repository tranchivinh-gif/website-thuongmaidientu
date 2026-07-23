<?php

class OrderHelper
{
    // Hàm render nút dựa vào trạng thái của các chi tiết đơn hàng
    public static function renderOrderDetailAction($status, $orderid, $productid, $quality, $unitPrice)
    {
        switch ($status) {

            case "cancel":
                return '
            <button disabled>
                Đã hủy
            </button>';

            case "pending":
                return '
            <form action="/my-orders/change-status/' . $orderid . '" method="POST">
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
            <form action="/my-orders/change-status/' . $orderid . '" method="POST" style="display:inline">
                <input type="hidden" name="orderid" value="' . $orderid . '">
                <input type="hidden" name="productid" value="' . $productid . '">
                <input type="hidden" name="status" value="completed">

                <button type="submit" onclick="return confirm(\'Sau khi xác nhận, bạn sẽ không thể hoàn hàng nữa! Đồng ý chứ?\')">
                    Đã nhận
                </button>
            </form>

            <form action="/my-orders/change-status/' . $orderid . '" method="POST" style="display:inline">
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

    public static function renderOrderDetailStatus($status)
    {
        switch ($status) {
            case "pending":
                return "Chờ xác nhận";

            case "shipping":
                return "Đang giao hàng";

            case "return":
                return "Đang hoàn hàng";

            case "requested":
                return "Đang duyệt yêu cầu";

            case "unreturn":
                return "Yêu cầu hoàn hàng bị từ chối";

            case "completed":
                return "Hoàn thành";

            case "cancel":
                return "Đã hủy";

            default:
                return "Không xác định";
        }
    }
}
