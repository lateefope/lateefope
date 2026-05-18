<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

final class Product extends Model
{
    protected string $table = 'products';

    public function featured(int $limit = 8): array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM products WHERE featured = 1 AND deleted_at IS NULL ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function bySlug(string $slug): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT p.*, c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.slug=:slug AND p.deleted_at IS NULL LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch() ?: null;
    }

    public function search(array $filters): array
    {
        $where = ['p.deleted_at IS NULL'];
        $params = [];
        if (!empty($filters['q'])) { $where[] = '(p.name LIKE :q OR p.tags LIKE :q)'; $params['q'] = '%' . $filters['q'] . '%'; }
        if (!empty($filters['category'])) { $where[] = 'c.slug = :category'; $params['category'] = $filters['category']; }
        $sql = 'SELECT p.*, c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE ' . implode(' AND ', $where) . ' ORDER BY p.created_at DESC LIMIT 24';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
