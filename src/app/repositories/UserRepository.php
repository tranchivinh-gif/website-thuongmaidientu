<?php

class UserRepository extends BaseModel
{
    public function getUserByEmail(string $email): ?User
    {
        $sql = "SELECT * FROM user WHERE Email = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? User::fromArray($data) : null;
    }

    public function updateLoginCount(User $user): bool
    {
        $sql = "UPDATE user
                SET LoginCount = LoginCount + 1
                WHERE UserID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$user->getUserID()]);

        return $stmt->rowCount() > 0;
    }

    public function addUser(User $user): bool
    {
        $sql = "INSERT INTO user (UserName, Email, Password, RoleID)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $user->getUserName(),
            $user->getEmail(),
            $user->getPassword(),
            $user->getRoleID()
        ]);
    }

    public function getUserById(int $userId): ?User
    {
        $sql = "SELECT *
            FROM user
            WHERE UserID = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? User::fromArray($data) : null;
    }

    public function updateProfile(User $user): bool
    {
        $sql = "
        UPDATE user
        SET
            Image = ?,
            Phone = ?,
            Address = ?
        WHERE UserID = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $user->getImage(),
            $user->getPhone(),
            $user->getAddress(),
            $user->getUserID()
        ]);
    }
}
