<?php

class EmployeeRepository extends BaseModel
{
    public function getShopIdByUserId($userid)
    {
        $sql = "SELECT ShopID 
                FROM employee
                WHERE UserID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$userid]);

        return $stmt->fetchColumn();
    }
}
