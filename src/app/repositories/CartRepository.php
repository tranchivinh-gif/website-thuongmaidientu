<?php

class CartRepository extends BaseModel
{
    public function getCart($userid)
    {
        $sql = "SELECT CartID FROM cart 
                WHERE UserID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userid]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCartDetail($cartid)
    {
        $sql = "SELECT cd.*, p.*
            FROM cart_detail cd
            JOIN product p ON cd.ProductID = p.ProductID
            WHERE cd.CartID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cartid]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createCart($userid)
    {
        $sql = "INSERT INTO cart 
                (UserID)
                VALUES(?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$userid]);

        return $this->db->lastInsertId();
    }

    public function addCartItem($data)
    {
        $sql = "INSERT INTO cart_detail 
                (CartID, ProductID, Quantity, Price)
                VALUES(?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$data["CartID"], $data["ProductID"], $data["Quantity"], $data["Price"]]);
    }
}