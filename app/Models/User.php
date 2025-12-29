<?php

namespace App\Models;

class User extends BaseModel
{
    protected string $table = 'users';

    public function authenticate(string $email, string $password)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email AND status = 'active' LIMIT 1";
        $user = $this->db->fetchOne($sql, ['email' => $email]);

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }

        return null;
    }

    public function getByEmail(string $email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        return $this->db->fetchOne($sql, ['email' => $email]);
    }
}
