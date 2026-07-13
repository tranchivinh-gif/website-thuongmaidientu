<?php

class AuthService
{
    private $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function login($email, $password)
    {
        $user = $this->userRepository->getUserByEmail($email);

        if (!$user) {
            return false;
        }

        if ($user["Password"] !== md5($password)) {
            return false;
        }

        return $user;
    }

    public function hasRole($roleId)
    {
        return isset($_SESSION["user"]) && $_SESSION["user"]["RoleID"] == $roleId;
    }

    public function signup($data)
    {
        // xử lý nghiệp vụ ở đây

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

        // 4. Mã hóa mật khẩu
        $password = md5($password);

        // 5. Gọi repository thêm user
        $status = $this->userRepository->addUser([
            "FullName" => $fullname,
            "Email" => $email,
            "Password" => $password,
            "RoleID" => $role
        ]);

        // 6. Trả về kết quả
        if ($status) {
            return [
                "success" => true,
                "message" => "Đăng ký thành công"
            ];
        } else {
            return [
                "success" => false,
                "message" => "Đăng ký thất bại"
            ];
        }
    }
}