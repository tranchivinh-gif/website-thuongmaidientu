<?php

class EmployeeService
{
    private $employeeRepository;

    public function __construct()
    {
        $this->employeeRepository = new EmployeeRepository();
    }

    public function getShopIdByUserId($userId)
    {
        return $this->employeeRepository->getShopIdByUserId($userId);
    }
}
