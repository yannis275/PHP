<?php

declare(strict_types=1);

namespace Annuaire\Dao;


use PDO;

final class LoanDao
{
    public function __construct(private PDO $pdo) {}
    public function create(int $userId, int $itemId): int
    {
        $statement = $this->pdo->prepare('INSERT INTO loans (user_id, item_id) VALUES (:user_id, :item_id)');
        $statement->execute(['user_id' => $userId, 'item_id' => $itemId]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findByIdForUser(int $loanId, int $userId): ?array
    {
        $statement = $this->pdo->prepare('SELECT loans.id, loans.user_id, loans.item_id, loans.borrowed_at, loans.returned_at, items.label AS item_label 
        FROM loans INNER JOIN items ON items.id = loans.item_id WHERE loans.id = :loan_id AND loans.user_id = :user_id');
        $statement->execute(['loan_id' => $loanId, 'user_id' => $userId,]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function findAllForUser(int $userId): array
    {
        $statement = $this->pdo->prepare('SELECT loans.id, loans.user_id, loans.item_id, loans.borrowed_at, loans.returned_at, items.label AS item_label 
        FROM loans INNER JOIN items ON items.id = loans.item_id WHERE loans.user_id = :user_id');

        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
