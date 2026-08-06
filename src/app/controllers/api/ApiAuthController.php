<?php

class ApiAuthController extends BaseApiController
{
    private $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login()
    {
        $input = json_decode(file_get_contents("php://input"), true);

        $result = $this->authService->login(
            $input["email"] ?? "",
            $input["password"] ?? ""
        );

        if (!$result) {
            return $this->json([
                "success" => false,
                "message" => "Email hoặc mật khẩu không đúng"
            ], 401);
        }

        $user = $result["user"];

        $this->authService->updateLoginCount($user);

        $token = JwtHelper::generateToken([
            "UserID" => $user->getUserID(),
            "RoleID" => $user->getRoleID()
        ]);

        $userData = [
            "UserID"     => $user->getUserID(),
            "RoleID"     => $user->getRoleID(),
            "UserName"   => $user->getUserName(),
            "Email"      => $user->getEmail(),
            "Image"      => $user->getImage(),
            "Phone"      => $user->getPhone(),
            "Address"    => $user->getAddress(),
            "Status"     => $user->getStatus(),
            "LoginCount" => $user->getLoginCount()
        ];

        return $this->json([
            "success" => true,
            "message" => "Đăng nhập thành công",
            "data" => [
                "token" => $token,
                "user" => $userData,
                "needSetupShop" => $result["needSetupShop"]
            ]
        ], 200);
    }
}
