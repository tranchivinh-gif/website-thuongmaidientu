<?php

class ProductRepository extends BaseModel
{
    public function getAllProducts()
    {
        $sql = "SELECT * FROM product";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
