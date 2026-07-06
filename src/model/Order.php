<?php

include_once __DIR__ . "/Database.php";

class Order
{
    // hàm tạo hóa đơn
    public function createNewOrder($data)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "insert into `order`
    (
        UserID,
        OrderDate,
        Total,
        Status,
        ShippingAddress,
        Note
    )
    values
    (
        '$data[userid]',
        '$data[orderdate]',
        '$data[total]',
        '$data[status]',
        '$data[shippingaddress]',
        '$data[note]'
    )";

        $result = $conn->query($sql);

        if ($result) {
            return $conn->insert_id;
        }

        return false;
    }

    // hàm lấy tất cả đơn hàng của người dùng
    public function getAllOrderByUserID($userid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "select * from `order` 
                where UserID = $userid
                and Status <> 'completed'
                order by OrderDate desc";

        $result = $conn->query($sql);

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    // hàm lấy tất cả đơn hàng theo shop để quản lý
    public function getAllOrderByShopID($shopid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "SELECT 
                o.OrderID, 
                o.OrderDate, 
                o.UserID, 
                sum(od.UnitPrice * od.Quantity) as Total, 
                o.Status
            from `order` o
            join order_detail od on o.OrderID = od.OrderID
            join product p on p.ProductID = od.ProductID
            where p.ShopID = $shopid
            GROUP by o.OrderID
            order by OrderDate desc";

        $result = $conn->query($sql);
        if (!$result) {
            return false;
        }

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    // hàm lấy chi tiết đơn hàng theo orderID để quản lý shop
    public function getOrderDetailByOrderID($orderid, $shopid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "SELECT 
                o.OrderID,
                p.ProductID,
                p.ProductName, 
                o.ShippingAddress, 
                od.Status
            from `order` o 
            join order_detail od on o.OrderID = od.OrderID 
            join product p on p.ProductID = od.ProductID 
            where o.OrderID = $orderid and p.ShopID = $shopid;";

        $result = $conn->query($sql);

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    // hàm cập nhật trạng thái hoàn thành của bảng Order đối với Khách hàng
    public function updateStatusOrderOfUserID($userid, $orderid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "update `order` 
                set Status = 'completed'
                where UserID = $userid and OrderID = $orderid";

        return  $conn->query($sql);
    }

    // hàm lấy giá tiền dựa vào orderid và productid nhằm tính lại tổng tiền order
    public function getTotalOfOrderDetail($orderid, $productid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "select (Quantity * UnitPrice) as Total
                from order_detail
                where OrderID = $orderid and ProductID = $productid";

        return $conn->query($sql)->fetch_assoc();
    }

    // hàm cập nhật tổng tiền sau khi hủy đơn hàng
    public function updateTotalOfOrder($orderid, $productid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        // lấy tổng tiền
        $total = floatval($this->getTotalOfOrderDetail($orderid, $productid)["Total"]);

        $sql = "update `order`
                set Total = Total - $total
                where OrderID = $orderid";

        return $conn->query($sql);
    }
}
