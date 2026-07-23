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
}
