<?php

class CategoryRepository extends BaseModel
{
    public function getAllCategories()
    {
        $sql = "SELECT CategoryID, CategoryName
                FROM category_product";

        $stmt = $this->db->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
