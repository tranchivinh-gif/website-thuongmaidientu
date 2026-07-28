<?php

class ShopService
{
    private $shopRepository;

    public function __construct()
    {
        $this->shopRepository = new ShopRepository();
    }

    public function getShopIdByUserId($userId)
    {
        return $this->shopRepository->getShopIdByUserId($userId);
    }

    public function getShopDetail($shopid)
    {
        $shopdetail = $this->shopRepository->getShopByShopID($shopid);

        if ($shopdetail) {
            return [
                "success" => true,
                "data" => $shopdetail
            ];
        }

        return [
            "success" => false,
            "message" => "Không tìm thấy cửa hàng"
        ];
    }

    public function createNewShop($data)
    {
        $data["image"] = UploadHelper::uploadImage(
            $data["logo"],
            "shop"
        );

        if ($data["image"]["success"] === false) {
            return [
                "success" => false,
                "message" => $data["image"]["message"]
            ];
        }

        $data["logo"] = $data["image"]["data"];
        $data["status"] = 1;

        $status = $this->shopRepository->createNewShop($data);

        return [
            "success" => $status,
            "message" => $status
                ? "Thiết lập cửa hàng thành công."
                : "Thiết lập cửa hàng thất bại."
        ];
    }
}
