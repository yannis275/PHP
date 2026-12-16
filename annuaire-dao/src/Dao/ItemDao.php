<?php

declare(strict_types=1);

namespace Annuaire\Dao;

use PDO;

final class ItemDao
{
    public function __construct(private PDO $pdo) {}
    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, label, total_quantity, available_quantity FROM items WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->normalize($row);
    }

    public function findAll(): array
    {
        $statement = $this->pdo->query('SELECT id, label, total_quantity, available_quantity FROM items');
        $rows = $statement->fetchAll((PDO::FETCH_ASSOC));
        return array_map(fn(array $row): array => $this->normalize($row), $rows);
    }

    public function updateAvailableQuantity(int $id, int $newQuantity): int
    {
        $statement = $this->pdo->prepare('UPDATE items SET available_quantity = :quantity WHERE id = :id ');
        $statement->execute(['quantity' => $newQuantity, 'id' => $id,]);
        return $statement->rowCount();
    }
    private function normalize(array $row): array
    {
        $row['id'] = (int) $row['id'];
        $row['total_quantity'] = (int) $row['total_quantity'];
        $row['available_quantity'] = (int) $row['available_quantity'];
        return $row;
    }
}
