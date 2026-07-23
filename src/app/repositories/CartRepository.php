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

    public function getProductIdInCartDetail($cartid, $productid)
    {
        $sql = "SELECT 1
            FROM cart_detail
            WHERE CartID = ? AND ProductID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cartid, $productid]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function updateQuantityOfProduct($cartid, $productid, $quantity)
    {
        $sql = "UPDATE cart_detail
                SET Quantity = Quantity + ?
                WHERE CartID = ? AND ProductID = ?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, $cartid, $productid]);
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

    public function deleteCartItem($cartid, $productIds)
    {
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));

        $sql = "DELETE FROM cart_detail
            WHERE CartID = ?
            AND ProductID IN ($placeholders)";

        $stmt = $this->db->prepare($sql);

        $params = array_merge([$cartid], $productIds);

        return $stmt->execute($params);
    }

    public function hasCartItems($cartid)
    {
        $sql = "SELECT * FROM cart_detail
            WHERE CartID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$cartid]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function deleteCart($cartid)
    {

        $sql = "DELETE FROM cart
            WHERE CartID = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$cartid]) !== false;
    }
}
