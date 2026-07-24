<?php

class CustomerRequestRepository extends BaseModel
{
    public function createCustomerRequest($data)
    {
        $sql = "INSERT INTO customer_request
                (UserID, OrderID, ProductID, Title, Content, Image)
                VALUES(?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        if ($stmt->execute([$data["UserID"], $data["OrderID"], $data["ProductID"], $data["Title"], $data["Content"], $data["Image"]])) {
            return $this->db->lastInsertId();
        }

        return false;
    }

    public function getRequestByRequestID($requestid)
    {
        $sql = "SELECT cr.*, u.Phone, u.UserName FROM customer_request cr
                JOIN user u ON u.UserID = cr.UserID
                WHERE RequestID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$requestid]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatusOfRequest($requestid, $status)
    {
        $sql = "UPDATE customer_request
                SET Status = ?
                WHERE RequestID = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$status, $requestid]);
    }
}
