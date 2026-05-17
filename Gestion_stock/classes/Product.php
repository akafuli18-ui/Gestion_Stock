<?php
class Product
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $stmt = $this->db->getPdo()->query('SELECT * FROM products ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->getPdo()->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->getPdo()->prepare('INSERT INTO products (name, sku, price, quantity, min_quantity, description, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
        return $stmt->execute([
            $data['name'],
            $data['sku'],
            $data['price'],
            $data['quantity'],
            $data['min_quantity'],
            $data['description'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->getPdo()->prepare('UPDATE products SET name = ?, sku = ?, price = ?, quantity = ?, min_quantity = ?, description = ? WHERE id = ?');
        return $stmt->execute([
            $data['name'],
            $data['sku'],
            $data['price'],
            $data['quantity'],
            $data['min_quantity'],
            $data['description'],
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->getPdo()->prepare('DELETE FROM products WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function adjustStock(int $productId, int $quantity, string $type, int $userId, string $notes = ''): bool
    {
        $product = $this->find($productId);
        if (!$product) {
            return false;
        }

        $quantity = abs($quantity);
        $newQuantity = $product['quantity'];

        if ($type === 'exit') {
            $newQuantity -= $quantity;
            if ($newQuantity < 0) {
                return false;
            }
        } else {
            $newQuantity += $quantity;
        }

        $pdo = $this->db->getPdo();
        $outerTransaction = $pdo->inTransaction();

        if (!$outerTransaction) {
            $pdo->beginTransaction();
        }

        $stmt = $pdo->prepare('UPDATE products SET quantity = ? WHERE id = ?');
        $stmt->execute([$newQuantity, $productId]);

        $stmt = $pdo->prepare('INSERT INTO stock_movements (product_id, user_id, quantity, type, notes, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$productId, $userId, $quantity, $type, $notes]);

        if (!$outerTransaction) {
            $pdo->commit();
        }

        return true;
    }

    public function getStockMovements(): array
    {
        $stmt = $this->db->getPdo()->query('SELECT sm.*, p.name AS product_name, u.fullname AS user_name FROM stock_movements sm JOIN products p ON sm.product_id = p.id JOIN users u ON sm.user_id = u.id ORDER BY sm.created_at DESC');
        return $stmt->fetchAll();
    }
}
