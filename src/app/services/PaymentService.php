<?php

class PaymentService
{
    private $paymentRepository;

    public function __construct()
    {
        $this->paymentRepository = new PaymentRepository();
    }

    public function getOrdersPayment($userid)
    {
        $orderspayment = $this->paymentRepository->getOrdersPayment($userid);

        if (!empty($orderspayment)) {
            return [
                "success" => true,
                "data" => $orderspayment
            ];
        }

        return [
            "success" => false
        ];
    }

    public function createNewPayment($data)
    {
        return  $this->paymentRepository->createNewPayment($data);
    }
}
