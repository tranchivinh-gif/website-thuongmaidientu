<?php

class OrderHelper
{
    public static function renderOrderDetailAction($status, $orderid, $productid, $quality, $unitPrice)
    {
        switch ($status) {

            case "cancel":
                return '
                <button disabled>Đã hủy</button>';

            case "pending":
                return '
                <form action="/my-orders/change-status/' . $orderid . '" method="POST">
                    <input type="hidden" name="orderid" value="' . $orderid . '">
                    <input type="hidden" name="productid" value="' . $productid . '">
                    <input type="hidden" name="quality" value="' . $quality . '">
                    <input type="hidden" name="status" value="cancel">
                    <input type="hidden" name="oldStatus" value="pending">

                    <button type="submit">Hủy</button>
                </form>';

            case "shipping":
                return '
                <form action="/my-orders/change-status/' . $orderid . '" method="POST" style="display:inline">
                    <input type="hidden" name="orderid" value="' . $orderid . '">
                    <input type="hidden" name="productid" value="' . $productid . '">
                    <input type="hidden" name="status" value="completed">
                    <input type="hidden" name="oldStatus" value="shipping">

                    <button type="submit" onclick="return confirm(\'Sau khi xác nhận, bạn sẽ không thể hoàn hàng nữa! Đồng ý chứ?\')">
                        Đã nhận
                    </button>
                </form>

                <form action="/my-orders/change-status/' . $orderid . '" method="POST" style="display:inline">
                    <input type="hidden" name="orderid" value="' . $orderid . '">
                    <input type="hidden" name="productid" value="' . $productid . '">
                    <input type="hidden" name="status" value="return">
                    <input type="hidden" name="oldStatus" value="shipping">

                    <button type="submit">Hoàn hàng</button>
                </form>';

            case "return":
                return '
                <button disabled>Đang hoàn hàng</button>';

            case "unreturn":
                return '
                <button disabled>Yêu cầu bị từ chối</button>';

            case "requested":
                return '
                <button disabled>Đang duyệt yêu cầu</button>';

            case "completed":
                return '
                <button disabled>Hoàn thành</button>';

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

    public static function renderUpdateStatusFailedMessage($oldStatus, $roleid)
    {
        if ($roleid == 3) {

            switch ($oldStatus) {
                case "pending":
                    return "Không thể hủy vì đơn hàng đã được chủ shop xác nhận.";

                case "shipping":
                    return "Không thể cập nhật vì đơn hàng không còn ở trạng thái Đang giao hàng.";

                case "return":
                    return "Không thể cập nhật vì yêu cầu hoàn hàng đã được xử lý.";

                case "requested":
                    return "Không thể cập nhật vì yêu cầu hoàn hàng đã được xử lý.";

                case "unreturn":
                    return "Không thể cập nhật vì yêu cầu hoàn hàng đã bị từ chối.";

                case "completed":
                    return "Không thể cập nhật vì đơn hàng đã hoàn thành.";

                case "cancel":
                    return "Không thể cập nhật vì đơn hàng đã bị hủy.";

                default:
                    return "Không thể cập nhật vì trạng thái đơn hàng đã thay đổi.";
            }
        } else {

            switch ($oldStatus) {
                case "pending":
                    return "Không thể cập nhật vì đơn hàng đã được khách hàng hủy.";

                case "shipping":
                    return "Không thể cập nhật vì trạng thái đơn hàng đã thay đổi.";

                case "return":
                    return "Không thể cập nhật vì khách hàng đã thay đổi yêu cầu hoàn hàng.";

                case "requested":
                    return "Không thể cập nhật vì yêu cầu hoàn hàng đã được xử lý.";

                case "unreturn":
                    return "Không thể cập nhật vì yêu cầu hoàn hàng đã bị từ chối.";

                case "completed":
                    return "Không thể cập nhật vì đơn hàng đã hoàn thành.";

                case "cancel":
                    return "Không thể cập nhật vì đơn hàng đã bị hủy.";

                default:
                    return "Không thể cập nhật vì trạng thái đơn hàng đã thay đổi.";
            }
        }
    }
}
