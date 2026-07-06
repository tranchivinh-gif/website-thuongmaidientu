<?php

include_once __DIR__ . "/Database.php";

class Product
{
    // hàm lấy sản phẩm để quản lý theo chủ shop userid
    public function getAllProductByShopId($shopid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }
        $sql = "select pd.*, s.ShopID, s.OwnerID from product pd join shop s on pd.ShopID = s.ShopID where pd.ShopID = $shopid";
        $result = $conn->query($sql);

        if (!$result) {
            return false;
        }

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    // hàm thêm sản phẩm vào database
    public function insertProduct($data)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "insert into product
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
            values
            (
                '$data[categoryid]',
                '$data[shopid]',
                '$data[productname]',
                '$data[price]',
                '$data[discount]',
                '$data[description]',
                '$data[image]',
                '$data[stock]',
                '$data[status]'
            )";

        $result = $conn->query($sql);

        if ($result) {
            return true;
        }

        return false;
    }

    // hàm lấy tất cả danh mục sản phẩm
    public function getAllCategoryProduct()
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }
        $sql = "select * from category_product";
        $result = $conn->query($sql);

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    // hàm lấy tất cả sản phẩm
    public function getAllProduct()
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }
        $sql = "select * from product";
        $result = $conn->query($sql);

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    // hàm lấy sẩn phẩm bằng productid
    public function getProductByID($productid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "select * from product where ProductID = $productid";
        $result = $conn->query($sql);

        if (!$result) {
            return null;
        }
        return $result->fetch_assoc();
    }

    // hàm cập nhật sản phẩm 
    public function updateProduct($data)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "update product
            set
                CategoryID = $data[categoryid],
                ShopID = $data[shopid],
                ProductName = '$data[productname]',
                Price = $data[price],
                Discount = $data[discount],
                Description = '$data[description]',
                Image = '$data[image]',
                Stock = $data[stock],
                Status = $data[status]
            where ProductID = $data[productid]";

        $result = $conn->query($sql);

        if ($result) {
            return $result;
        }

        return false;
    }

    // hàm xóa sản phẩm bằng id
    public function deleteProductByID($productid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "delete from product where ProductID = $productid";

        $result = $conn->query($sql);

        if ($result) {
            return true;
        }

        return false;
    }

    // hàm lấy chi tiết sản phẩm
    public function getProductDetail($productid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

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
            WHERE p.ProductID = $productid";

        $result = $conn->query($sql);

        if (!$result) {
            return null;
        }

        return $result->fetch_assoc();
    }

    // hàm lấy tồn kho sẩn phẩm bằng productid
    public function getStockProductByID($productid)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "select Stock, ProductName from product where ProductID = $productid";
        $result = $conn->query($sql);

        if (!$result) {
            return null;
        }
        return $result->fetch_assoc();
    }

    // hàm cập nhật tồn kho sẩn phẩm bằng productid
    public function updateStockProductByID($productid, $quanlity)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "update product set Stock = Stock - $quanlity where ProductID = $productid";
        return $conn->query($sql);
    }

    // hàm cập nhật số lượng sản phẩm sau khi hủy đơn hàng
    public function updateQualityOfProduct($productid, $quality)
    {
        $db = new Database();
        $conn = $db->moKetNoi();

        if (!$conn) {
            die("Lỗi kết nối database!");
        }

        $sql = "update product
                set Stock = Stock + $quality
                where ProductID = $productid";

        return $conn->query($sql);
    }
}
