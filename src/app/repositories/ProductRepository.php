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

    public function getAllProductsByCategory($productid)
    {
        $sql = "SELECT * FROM product
                WHERE CategoryID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$productid]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllProductByName($productname)
    {
        $sql = "SELECT * FROM product
                WHERE ProductName LIKE ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute(["%{$productname}%"]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllProductsByShopID($shopid)
    {
        $sql = "SELECT * FROM product
                WHERE ShopID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$shopid]);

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

    public function addProduct($data)
    {
        $sql = "INSERT INTO product
            (
                CategoryID,
                ShopID,
                ProductName,
                Price,
                Discount,
                Description,
                Image,
                Stock,
                Status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data["categoryId"],
            $data["shopId"],
            $data["productName"],
            $data["price"],
            $data["discount"],
            $data["description"],
            $data["image"],
            $data["stock"],
            $data["status"]
        ]);
    }

    public function getProductDetailForEdit($productid)
    {
        $sql = "SELECT *
            FROM product 
            WHERE ProductID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$productid]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function editProduct($data)
    {
        $sql = "UPDATE product
                SET
                    CategoryID = ?,
                    ProductName = ?,
                    Price = ?,
                    Discount = ?,
                    Description = ?,
                    Image = ?,
                    Stock = ?,
                    Status = ?
                WHERE ProductID = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data["CategoryID"],
            $data["ProductName"],
            $data["Price"],
            $data["Discount"],
            $data["Description"],
            $data["Image"],
            $data["Stock"],
            $data["Status"],
            $data["ProductID"]
        ]);
    }

    public function getImageByProductID($productid)
    {
        $sql = "SELECT Image FROM product
                WHERE ProductID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$productid]);

        return $stmt->fetchColumn();
    }

    public function deleteProduct($productid)
    {
        $sql = "DELETE FROM product
                WHERE ProductID = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([$productid]);
    }
}
