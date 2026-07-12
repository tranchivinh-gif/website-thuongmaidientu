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
}
