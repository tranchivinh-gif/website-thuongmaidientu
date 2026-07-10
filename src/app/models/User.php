<?php

class User extends BaseModel
{
    public function getAllUsers()
    {
        $sql = "SELECT * FROM users";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
