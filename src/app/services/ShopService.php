<?php

class ShopService
{
    private $shopRepository;
    private $employeeService;

    public function __construct()
    {
        $this->shopRepository = new ShopRepository();
        $this->employeeService = new EmployeeService();
    }

    public function getShopIdByUserId($userId, $roleid)
    {
        if ($roleid == 4) {
            return $this->shopRepository->getShopIdByUserId($userId);
        }

        if ($roleid == 2) {
            return $this->employeeService->getShopIdByUserId($userId);
        }

        return null;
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
