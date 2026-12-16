<?php

require_once __DIR__ . '/Model.php';

class Product extends Model
{

    public function all(): array {
        $sql = "SELECT * FROM products";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): array|false {
        $sql = "SELECT * FROM products WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data): string {
        $sql = "INSERT INTO products (
            category_id,
            name,
            sku,
            description,
            price,
            stock
            ) VALUES (
            :category_id,
            :name,
            :sku,
            :description,
            :price,
            :stock)
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return $this->db->lastInsertId();
    }

    public function update($id, $data): bool {
        $sql = "UPDATE products SET 
            category_id = :category_id,
            name = :name,
            sku = :sku,
            description = :description,
            price = :price,
            stock = :stock
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'sku' => $data['sku'],
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'id' => $id
        ]);
    }

    public function delete(int $id): int {
        $sql = "DELETE FROM products WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->rowCount();
    }
}