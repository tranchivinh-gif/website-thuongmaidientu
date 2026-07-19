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

    public function getProductDetail($id)
    {
        $sql = "SELECT 
                p.ProductID,
                p.CategoryID,
                p.ShopID,
                p.ProductName,
                p.Price,
                p.Discount,
                p.Description AS ProductDescription,
                p.Image,
                p.Stock,
                p.Status,

                c.CategoryName,
                c.Description AS CategoryDescription,

                s.ShopName,
                s.Description AS ShopDescription,
                s.Logo,
                s.Status AS ShopStatus

            FROM product p
            LEFT JOIN category_product c ON p.CategoryID = c.CategoryID
            LEFT JOIN shop s ON p.ShopID = s.ShopID
            WHERE p.ProductID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPriceProduct($productid)
    {
        $sql = "SELECT Price, Discount 
                FROM product
                WHERE ProductID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productid]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPriceProducts($productIds)
    {
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));

        $sql = "SELECT ProductID, Price, Discount
            FROM product
            WHERE ProductID IN ($placeholders)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute($productIds);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateQuantityOfProduct($items)
    {
        $cases = [];
        $caseParams = [];

        $productIds = [];
        $inParams = [];

        foreach ($items as $item) {
            $cases[] = "WHEN ? THEN Stock - ?";

            $caseParams[] = $item["ProductID"];
            $caseParams[] = $item["Quantity"];

            $productIds[] = "?";
            $inParams[] = $item["ProductID"];
        }

        $sql = "
        UPDATE product
        SET Stock = CASE ProductID
            " . implode(" ", $cases) . "
        END
        WHERE ProductID IN (" . implode(",", $productIds) . ")
    ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(array_merge($caseParams, $inParams));
    }

    public function getProductsToManage($shopid)
    {
        $sql = "SELECT * 
                FROM product
                WHERE ShopID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$shopid]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
