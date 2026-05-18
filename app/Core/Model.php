<?php
declare(strict_types=1);

namespace App\Core;

abstract class Model
{
    protected string $table;

    public function find(int|string $id): ?array
    {
        $stmt = Database::pdo()->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function paginate(int $page = 1, int $perPage = 12, string $where = 'deleted_at IS NULL', array $params = []): array
    {
        $offset = max(0, ($page - 1) * $perPage);
        $stmt = Database::pdo()->prepare("SELECT * FROM {$this->table} WHERE {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
