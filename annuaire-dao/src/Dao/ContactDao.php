<?php
declare(strict_types=1);
namespace Annuaire\Dao;
use PDO;
final class ContactDao
{
public function __construct(private PDO $pdo)
{
}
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
}