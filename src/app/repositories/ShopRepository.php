<?php

class ShopRepository extends BaseModel
{
    public function getShopIdByUserId($userid)
    {
        $sql = "SELECT ShopID 
                FROM shop
                WHERE OwnerID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$userid]);

        return $stmt->fetchColumn();
    }

    public function getShopByShopID($shopid)
    {
        $sql = "SELECT s.*, u.UserName 
                FROM shop s JOIN user u ON s.OwnerID = u.UserID
                WHERE ShopID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$shopid]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
