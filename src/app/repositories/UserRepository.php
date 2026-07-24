<?php

class UserRepository extends BaseModel
{
    public function getUserByEmail($email)
    {
        $sql = "SELECT * FROM user WHERE Email = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateLoginCount($userid)
    {
        $sql = "UPDATE user SET LoginCount = LoginCount + 1 WHERE UserID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$userid]);

        return $stmt->rowCount() > 0;
    }

    public function addUser($data)
    {
        $sql = "
        INSERT INTO user (UserName, Email, Password, RoleID)
        VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data["FullName"],
            $data["Email"],
            $data["Password"],
            $data["RoleID"]
        ]);
    }

    public function getUserById($userId)
    {
        $sql = "SELECT *
            FROM user
            WHERE UserID = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([$userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($data)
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
            $data["Image"],
            $data["Phone"],
            $data["Address"],
            $data["UserID"]
        ]);
    }
}
