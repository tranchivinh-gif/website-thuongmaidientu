<?php

class OrderRepository extends BaseModel
{
    public function getUserOrders($userid)
    {
        $sql = "SELECT * FROM `order`
                WHERE UserID = ? AND Status NOT IN ('completed')
                ORDER BY OrderDate DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userid]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserOrderDetails($orderids)
    {
        $placeholders = implode(',', array_fill(0, count($orderids), '?'));

        $sql = "SELECT od.*, p.ProductName, p.Image FROM `order_detail` od
                JOIN product p 
                ON p.ProductID = od.ProductID
                WHERE od.OrderID IN ($placeholders) AND od.Status NOT IN ('completed')";

        $stmt = $this->db->prepare($sql);

        $stmt->execute($orderids);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // public function createOrder($userid, $data)
    // {
    //     $sql = "INSERT INTO `order` 
    //             (UserID, OrderDate, Total, Status, ShippingAddress, Note)
    //             VALUES(?, ?, ?, ?, ?, ?)";

    //     $stmt = $this->db->prepare($sql);

    //     $stmt->execute([$userid]);

    //     return $this->db->lastInsertId();
    // }
}
