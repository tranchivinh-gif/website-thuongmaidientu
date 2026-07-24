<?php

class User
{
    private ?int $userID = null;
    private ?int $roleID = null;

    private ?string $userName = null;
    private ?string $email = null;
    private ?string $password = null;

    private ?string $image = null;
    private ?string $phone = null;
    private ?string $address = null;

    private ?int $status = null;
    private int $loginCount = 0;

    public function __construct(
        ?int $userID = null,
        ?int $roleID = null,
        ?string $userName = null,
        ?string $email = null,
        ?string $password = null,
        ?string $image = null,
        ?string $phone = null,
        ?string $address = null,
        ?int $status = null,
        int $loginCount = 0
    ) {
        $this->userID = $userID;
        $this->roleID = $roleID;
        $this->userName = $userName;
        $this->email = $email;
        $this->password = $password;
        $this->image = $image;
        $this->phone = $phone;
        $this->address = $address;
        $this->status = $status;
        $this->loginCount = $loginCount;
    }

    public function getUserID(): ?int
    {
        return $this->userID;
    }

    public function setUserID(?int $userID): void
    {
        $this->userID = $userID;
    }

    public function getRoleID(): ?int
    {
        return $this->roleID;
    }

    public function setRoleID(?int $roleID): void
    {
        $this->roleID = $roleID;
    }

    public function getUserName(): ?string
    {
        return $this->userName;
    }

    public function setUserName(?string $userName): void
    {
        $this->userName = $userName;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): void
    {
        $this->image = $image;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): void
    {
        $this->address = $address;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): void
    {
        $this->status = $status;
    }

    public function getLoginCount(): int
    {
        return $this->loginCount;
    }

    public function setLoginCount(int $loginCount): void
    {
        $this->loginCount = $loginCount;
    }

    public static function fromArray(array $data): User
    {
        return new User(
            $data["UserID"] ?? null,
            $data["RoleID"] ?? null,
            $data["UserName"] ?? null,
            $data["Email"] ?? null,
            $data["Password"] ?? null,
            $data["Image"] ?? null,
            $data["Phone"] ?? null,
            $data["Address"] ?? null,
            $data["Status"] ?? null,
            $data["LoginCount"] ?? 0
        );
    }

    public function toArray(): array
    {
        return [
            "UserID" => $this->userID,
            "RoleID" => $this->roleID,
            "UserName" => $this->userName,
            "Email" => $this->email,
            "Password" => $this->password,
            "Image" => $this->image,
            "Phone" => $this->phone,
            "Address" => $this->address,
            "Status" => $this->status,
            "LoginCount" => $this->loginCount,
        ];
    }
}
