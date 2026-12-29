<?php

namespace app\models;

use flight\database\PdoWrapper;

class Admin
{
    public function __construct(private PdoWrapper $db) {}

    public function verifier(string $email, string $motDePasse): ?array
    {
        $admin = $this->trouverParEmail($email);

        if ($admin && password_verify($motDePasse, $admin['mot_de_passe'])) {
            return $admin;
        }

        return null;
    }

    public function trouverParEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, mot_de_passe FROM admins WHERE lower(email) = lower(?)'
        );
        $stmt->execute([$email]);

        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }
}