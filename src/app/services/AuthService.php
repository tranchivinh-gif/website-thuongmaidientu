<?php

class AuthService
{
    private $userRepository;
    private $shopService;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
        $this->shopService = new ShopService();
    }

    public function login($email, $password)
    {
        $user = $this->userRepository->getUserByEmail($email);

        if (!$user) {
            return false;
        }

        if ($user->getPassword() !== md5($password)) {
            return false;
        }

        $needSetupShop = false;

        if ($user->getRoleID() == 2) {
            $shopId = $this->shopService->getShopIdByUserId($user->getUserID());

            if (empty($shopId)) {
                $needSetupShop = true;
            }
        }

        return [
            "user" => $user,
            "needSetupShop" => $needSetupShop
        ];
    }

    public function updateLoginCount(User $user)
    {
        $this->userRepository->updateLoginCount($user);
    }

    public function signup($data)
    {
        // 1. Lấy dữ liệu từ $data
        $fullname   = trim($data["txtfullname"]);
        $email      = trim($data["txtemail"]);
        $password   = $data["txtpassword"];
        $repassword = $data["txtrepassword"];
        $role       = $data["slcrole"];

        // 2. Kiểm tra email đã tồn tại
        $user = $this->userRepository->getUserByEmail($email);
        if ($user) {
            return [
                "success" => false,
                "message" => "Email đã tồn tại"
            ];
        }

        // 3. Kiểm tra mật khẩu nhập lại
        if ($password !== $repassword) {
            return [
                "success" => false,
                "message" => "Mật khẩu nhập lại không khớp"
            ];
        }

        // 4. Tạo User Entity
        $user = new User(
            roleID: $role,
            userName: $fullname,
            email: $email,
            password: md5($password),
            status: 1
        );

        // 5. Gọi repository thêm user
        $status = $this->userRepository->addUser($user);

        // 6. Trả về kết quả
        if ($status) {
            return [
                "success" => true,
                "message" => "Đăng ký thành công",
                "role" => ($user->getRoleID() == 2)
            ];
        }

        return [
            "success" => false,
            "message" => "Đăng ký thất bại"
        ];
    }
}
