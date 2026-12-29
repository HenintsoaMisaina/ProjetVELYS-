<?php

namespace app\models;

use flight\database\PdoWrapper;

class TentativeConnexion
{
    public function __construct(private PdoWrapper $db) {}

    public function estBloque(string $email, string $ip): bool
    {
        $stmt = $this->db->prepare(
            "SELECT count(*) FROM tentatives_connexion
             WHERE lower(email) = lower(?) AND ip = ?
             AND cree_le > now() - interval '15 minutes'"
        );
        $stmt->execute([$email, $ip]);

        return (int) $stmt->fetchColumn() >= 5;
    }

    public function enregistrerEchec(string $email, string $ip): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tentatives_connexion (email, ip) VALUES (?, ?)'
        );
        $stmt->execute([$email, $ip]);
    }

    public function effacer(string $email, string $ip): void
    {
        $stmt = $this->db->prepare(
            'DELETE FROM tentatives_connexion WHERE lower(email) = lower(?) AND ip = ?'
        );
        $stmt->execute([$email, $ip]);
    }
}