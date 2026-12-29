<?php

namespace app\models;

use flight\database\PdoWrapper;

class Temoignage
{
    public function __construct(private PdoWrapper $db) {}

    public function tous(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM temoignages ORDER BY cree_le DESC, id DESC');
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function publies(): array
    {
        $stmt = $this->db->prepare(
            'SELECT prenom, texte, texte_en FROM temoignages
         WHERE visible = TRUE
         ORDER BY cree_le DESC, id DESC
         LIMIT 3'
        );
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM temoignages WHERE id = ?');
        $stmt->execute([$id]);

        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    public function creer(array $d): void
    {
        $this->db->prepare(
            'INSERT INTO temoignages (prenom, type_voyage, texte, texte_en, accord_client)
             VALUES (?, ?, ?, ?, ?)'
        )->execute($this->valeurs($d));
    }

    public function modifier(int $id, array $d): void
    {
        // Sans accord du client, le témoignage est automatiquement dépublié
        $this->db->prepare(
            'UPDATE temoignages SET prenom = ?, type_voyage = ?, texte = ?, texte_en = ?,
             accord_client = ?, visible = visible AND ? WHERE id = ?'
        )->execute([...$this->valeurs($d), (int) $d['accord_client'], $id]);
    }

    public function changerVisibilite(int $id, bool $visible): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE temoignages SET visible = ? WHERE id = ? AND (accord_client OR NOT ?)'
        );
        $stmt->execute([(int) $visible, $id, (int) $visible]);

        return $stmt->rowCount() === 1;
    }

    public function supprimer(int $id): void
    {
        $this->db->prepare('DELETE FROM temoignages WHERE id = ?')->execute([$id]);
    }

    private function valeurs(array $d): array
    {
        return [$d['prenom'], $d['type_voyage'] ?: null, $d['texte'], $d['texte_en'] ?: null, (int) $d['accord_client']];
    }
}
