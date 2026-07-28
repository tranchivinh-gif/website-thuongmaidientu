<?php

class ShopService
{
    private $shopRepository;

    public function __construct()
    {
        $this->shopRepository = new ShopRepository();
    }

    public function getShopIdByUserId($userId, $roleid)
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
}
