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
            'SELECT id, name, email FROM contacts WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }
    public function findAll(): array
    {
        $statement = $this->pdo->query('SELECT id, name, email FROM contacts ORDER BY name');
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function create(string $name, string $email): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO contacts (name, email) VALUES (:name, :email)'
        );
        $statement->execute(['name' => $name, 'email' => $email]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $name, string $email): int
    {
        $statement = $this->pdo->prepare(
            'UPDATE contacts SET name = :name, email = :email WHERE id = :id'
        );
        $statement->execute(['id' => $id, 'name' => $name, 'email' => $email]);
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
