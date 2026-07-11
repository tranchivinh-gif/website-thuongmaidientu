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
}
