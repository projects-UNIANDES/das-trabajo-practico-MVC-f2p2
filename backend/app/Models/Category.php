<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Category
{
    public function __construct(private PDO $db)
    {
    }

    /** @return array<int, array{id: int, name: string}> */
    public function all(): array
    {
        $rows = $this->db->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

        return array_map(
            static fn (array $row): array => ['id' => (int) $row['id'], 'name' => $row['name']],
            $rows,
        );
    }

    public function exists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return (bool) $stmt->fetchColumn();
    }
}
