<?php

namespace Models;

use Core\Database;
use PDO;

class User
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("
            SELECT users.id, users.name, users.email, users.password, roles.name AS role
            FROM users
            JOIN roles ON roles.id = users.role_id
            WHERE users.email = ?
            LIMIT 1
        ");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
