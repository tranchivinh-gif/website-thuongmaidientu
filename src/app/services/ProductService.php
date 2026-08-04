<?php

class ProductService
{
    private $productRepository;
    private $shopService;

    public function __construct()
    {
        $this->productRepository = new ProductRepository();
        $this->shopService = new ShopService();
    }

    public function getAllProducts()
    {
        return [
            "success" => true,
            "data" => $this->productRepository->getAllProducts()
        ];
    }

    public function getAllProductsByCategory($productid)
    {
        return [
            "success" => true,
            "data" => $this->productRepository->getAllProductsByCategory($productid)
        ];
    }

    public function getAllProductByName($productname)
    {
        return [
            "success" => true,
            "data" => $this->productRepository->getAllProductByName($productname)
        ];
    }

    public function getAllProductsByShopID($shopid)
    {
        return [
            "success" => true,
            "data" => $this->productRepository->getAllProductsByShopID($shopid)
        ];
    }

    public function getProductDetail($id)
    {
        $product = $this->productRepository->getProductDetail($id);

        if ($product) {
            return [
                "success" => true,
                "data" => $product
            ];
        }

        return [
            "success" => false,
            "message" => "Không tìm thấy sản phẩm"
        ];
    }

    public function getPriceProduct($productid)
    {
        $product = $this->productRepository->getPriceProduct($productid);

        $price = $product["Price"];

        if ($product["Discount"] > 0) {
            $price = $product["Discount"];
        }

        return [
            "success" => true,
            "data" => $price
        ];
    }

    public function getPriceProducts($productIds)
    {
        $products = $this->productRepository->getPriceProducts($productIds);

        return [
            "success" => true,
            "data" => $products
        ];
    }

    public function updateQuantityOfProduct($items)
    {
        return $this->productRepository->updateQuantityOfProduct($items);
    }

    public function getProductsOfOwner($userid, $roleid)
    {
        $shopid = $this->shopService->getShopIdByUserId($userid, $roleid);

        if ($shopid) {
            return [
                "success" => true,
                "data" => $this->productRepository->getProductsToManage($shopid)
            ];
        } else {
            return [
                "success" => false,
                "data" => [],
                "message" => "Bạn chưa thiết lập cửa hàng!"
            ];
        }
    }

    public function addProduct($userId, $roleId, $data)
    {
        $shopId = $this->shopService->getShopIdByUserId($userId, $roleId);

        $data["shopId"] = $shopId;

        $data["image"] = UploadHelper::uploadImage(
            $data["image"],
            "products"
        );

        if ($data["image"]["success"] === false) {
            return [
                "success" => false,
                "message" => $data["image"]["message"]
            ];
        }

        $data["image"] = $data["image"]["data"];

        $status = $this->productRepository->addProduct($data);

        return [
            "success" => $status,
            "message" => $status
                ? "Thêm sản phẩm thành công."
                : "Thêm sản phẩm thất bại."
        ];
    }

    public function getProductDetailForEdit($productid)
    {
        $productdetail = $this->productRepository->getProductDetailForEdit($productid);

        if ($productdetail) {
            return [
                "success" => true,
                "data" => $productdetail
            ];
        }

        return [
            "success" => false,
            "message" => "Không tìm thấy sản phẩm"
        ];
    }

    public function editProduct($data)
    {
        $data["Image"] = UploadHelper::uploadImage(
            $data["Image"],
            "products",
            $data["OldImage"]
        );

        if ($data["Image"]["success"] === false) {
            return [
                "success" => false,
                "message" => "Upload ảnh thất bại."
            ];
        }

        $data["Image"] = $data["Image"]["data"];

        $status = $this->productRepository->editProduct($data);

        return [
            "success" => $status,
            "message" => $status
                ? "Sửa sản phẩm thành công."
                : "Sửa sản phẩm thất bại."
        ];
    }

    public function editProductAPI($data)
    {
        $result = $this->getProductDetailForEdit($data["ProductID"]);

        if (!$result["success"]) {
            return $result;
        }

        $product = $result["data"];

        $data["CategoryID"]  = $data["CategoryID"]  ?? $product["CategoryID"];
        $data["ProductName"] = $data["ProductName"] ?? $product["ProductName"];
        $data["Price"]       = $data["Price"]       ?? $product["Price"];
        $data["Discount"]    = $data["Discount"]    ?? $product["Discount"];
        $data["Description"] = $data["Description"] ?? $product["Description"];
        $data["Stock"]       = $data["Stock"]       ?? $product["Stock"];
        $data["Status"]      = $data["Status"]      ?? $product["Status"];
        $data["OldImage"]    = $product["Image"];

        $image = UploadHelper::uploadImage(
            $data["Image"],
            "products",
            $data["OldImage"]
        );

        if ($image["success"] === false) {
            return [
                "success" => false,
                "message" => "Upload ảnh thất bại."
            ];
        }

        $data["Image"] = $image["data"];

        $status = $this->productRepository->editProduct($data);

        return [
            "success" => $status,
            "message" => $status
                ? "Sửa sản phẩm thành công."
                : "Sửa sản phẩm thất bại."
        ];
    }

    public function deleteProduct($productid)
    {
        $oldImage = $this->productRepository->getImageByProductID($productid);

        if ($oldImage) {
            UploadHelper::deleteImage($oldImage, "products");
        }

        $status = $this->productRepository->deleteProduct($productid);

        return [
            "success" => $status,
            "message" => $status
                ? "Xóa sản phẩm thành công."
                : "Xóa sản phẩm thất bại."
        ];
    }
}
