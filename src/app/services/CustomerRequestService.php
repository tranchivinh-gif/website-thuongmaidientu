<?php

class CustomerRequestService
{

    private $customerRequestRepository;

    public function __construct()
    {
        $this->customerRequestRepository = new CustomerRequestRepository();
    }

    public function createCustomerRequest($data)
    {
        $result = $this->customerRequestRepository->createCustomerRequest($data);

        return [
            "success" => $result !== false,
            "message" => $result
                ? "Gửi yêu cầu thành công!"
                : "Gửi yêu cầu thất bại!",
            "customerRequestID" => $result
        ];
    }

    public function getRequestByRequestID($requestid)
    {
        $result = $this->customerRequestRepository->getRequestByRequestID($requestid);

        if ($result) {
            return [
                "success" => true,
                "data" => $result
            ];
        }

        return [
            "success" => false,
            "message" => "Không tìm thấy yêu cầu."
        ];
    }

    public function updateStatusOfRequest($requestid, $status)
    {
        $result = $this->customerRequestRepository->updateStatusOfRequest($requestid, $status);

        return [
            "message" => $result
                ? "Thành công!"
                : "Thất bại!"
        ];
    }
}
