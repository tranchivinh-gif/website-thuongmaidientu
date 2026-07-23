<?php

class PaymentRepository extends BaseModel
{
    public function getOrdersPayment($orderid)
    {
        $sql = "SELECT * FROM `payment`
                WHERE OrderID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$orderid]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createNewPayment($data)
    {
        $sql = "INSERT INTO `payment`
            (OrderID, PaymentMethod, Amount, PaymentDate, Status)
            VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        if ($stmt->execute([$data["OrderID"], $data["PaymentMethod"], $data["Amount"], $data["PaymentDate"], $data["Status"]])) {
            return $this->db->lastInsertId();
        }

        return false;
    }
}
