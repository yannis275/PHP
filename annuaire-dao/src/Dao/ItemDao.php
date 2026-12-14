<?php

declare(strict_types=1);

namespace Annuaire\Dao;

use PDO;

final class ItemDao
{
    public function __construct(private PDO $pdo) 
    {
    }
    public function findById(int $id): ?array {
        $statement = $this->pdo->prepare(
            'SELECT id, label, total_quantity, available_quantity FROM items WHERE id = id' 
        ); 
        $statement->execute(['id' => $id]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $row; 
    }
}
