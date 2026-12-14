<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Product
{
    public const UNITS = ['unit', 'box', 'bag', 'meter', 'kg', 'gallon', 'roll'];

    private const SELECT = 'SELECT p.id, p.code, p.name, p.description, p.category_id,
                                   c.name AS category_name, p.unit, p.price, p.stock
                            FROM products p
                            INNER JOIN categories c ON c.id = p.category_id';

    public function __construct(private PDO $db) {}

    public function all(string $search = '', ?int $categoryId = null): array
    {
        $sql = self::SELECT;
        $where = [];
        $params = [];

        if ($search !== '') {

            $where[] = '(p.name LIKE :search_name OR p.code LIKE :search_code)';
            $params['search_name'] = '%' . $search . '%';
            $params['search_code'] = '%' . $search . '%';
        }

        if ($categoryId !== null) {
            $where[] = 'p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $stmt = $this->db->prepare($sql . ' ORDER BY p.name');
        $stmt->execute($params);

        return array_map($this->castRow(...), $stmt->fetchAll());
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE p.id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->castRow($row) : null;
    }

    public function codeExists(string $code, ?int $ignoreId = null): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM products WHERE code = :code AND id <> :ignore_id');
        $stmt->execute(['code' => $code, 'ignore_id' => $ignoreId ?? 0]);

        return (bool) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (code, name, description, category_id, unit, price, stock)
             VALUES (:code, :name, :description, :category_id, :unit, :price, :stock)'
        );
        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE products
             SET code = :code, name = :name, description = :description, category_id = :category_id,
                 unit = :unit, price = :price, stock = :stock
             WHERE id = :id'
        );
        $stmt->execute($data + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }


    private function castRow(array $row): array
    {
        $row['id'] = (int) $row['id'];
        $row['category_id'] = (int) $row['category_id'];
        $row['price'] = (float) $row['price'];
        $row['stock'] = (int) $row['stock'];

        return $row;
    }
}
