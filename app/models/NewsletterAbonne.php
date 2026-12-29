<?php

namespace app\models;

use flight\database\PdoWrapper;

class NewsletterAbonne
{
    public function __construct(private PdoWrapper $db)
    {
    }
    public function tous(): array
    {
        $stmt = $this->db->prepare(
            'SELECT reference, email, langue, actif, inscrit_le
             FROM newsletter_abonnes ORDER BY inscrit_le DESC, id DESC'
        );
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    public function inscrire(string $email, string $langue): void
    {
        // La référence NEW... est générée par le trigger.
        // Un e-mail déjà connu est réactivé, sans doublon ni erreur.
        $this->db->prepare(
            'INSERT INTO newsletter_abonnes (email, langue) VALUES (?, ?)
             ON CONFLICT ((LOWER(email)))
             DO UPDATE SET actif = TRUE, langue = EXCLUDED.langue'
        )->execute([$email, $langue]);
    }
}