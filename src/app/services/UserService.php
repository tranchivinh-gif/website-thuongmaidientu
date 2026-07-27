<?php

class UserService
{
    private $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function getUserById($userId)
    {
        $user = $this->userRepository->getUserById($userId);

        if (!$user) {
            return [
                "success" => false,
                "message" => "Không tìm thấy người dùng"
            ];
        }

        return [
            "success" => true,
            "data" => $user
        ];
    }

    public function updateProfile($data)
    {
        $image = UploadHelper::uploadImage(
            $data["Image"],
            "users",
            $data["OldImage"]
        );

        if ($image === false) {
            return [
                "success" => false,
                "message" => "Upload ảnh thất bại"
            ];
        }

        $user = new User(
            userID: $data["UserID"],
            phone: $data["Phone"],
            address: $data["Address"],
            image: $image
        );

        $result = $this->userRepository->updateProfile($user);

        if (!$result) {
            return [
                "success" => false,
                "message" => "Cập nhật thông tin thất bại"
            ];
        }

        $_SESSION["user"] = $this->userRepository->getUserById($user->getUserID())->toArray();

        return [
            "success" => true,
            "message" => "Cập nhật thông tin thành công"
        ];
    }
}
