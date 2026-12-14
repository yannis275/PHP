<?php

declare(strict_types=1);

namespace Annuaire\Dao;

use PDO;

final class ContactDao
{
    public function __construct(private PDO $pdo) {}
    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, nom, prenom, email FROM contacts WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }
    public function findAll(): array
    {
        $statement = $this->pdo->query('SELECT id, nom, prenom, email FROM contacts ORDER BY nom');
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function create(string $name, string $prenom,  string $email): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO contacts (nom, prenom,  email) VALUES (:nom, :prenom, :email)'
        );
        $statement->execute(['nom' => $name, 'prenom' => $prenom, 'email' => $email]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $name, string $prenom,  string $email): int
    {
        $statement = $this->pdo->prepare(
            'UPDATE contacts SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id'
        );
        $statement->execute(['id' => $id, 'nom' => $name, 'prenom' => $prenom, 'email' => $email]);
        return $statement->rowCount();
    }
    public function delete(int $id): int
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM contacts WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->rowCount();
    }
}
