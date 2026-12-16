<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class AjouterEtudiant
{
    public function __construct(private PDO $db) {}

    public function ajouter(array $data): int
    {
        $sql = 'INSERT INTO etudiant (nom, prenom, email, promo) VALUES (:nom, :prenom, :email, :promo)';
        $st = $this->db->prepare($sql);

        $st->execute([
            ':nom'    => trim((string) ($data['nom'] ?? '')),
            ':prenom' => trim((string) ($data['prenom'] ?? '')),
            ':email'  => trim((string) ($data['email'] ?? '')),
            ':promo'  => trim((string) ($data['promo'] ?? '')),
        ]);

        return (int) $this->db->lastInsertId();
    }
}