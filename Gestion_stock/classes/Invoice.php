<?php
class Invoice
{
    private Database $db;
    private Product $product;

    public function __construct(Database $db, Product $product)
    {
        $this->db = $db;
        $this->product = $product;
    }

    public function all(): array
    {
        $stmt = $this->db->getPdo()->query('SELECT i.*, u.fullname AS user_name, (SELECT SUM(total) FROM invoice_items WHERE invoice_id = i.id) AS total_amount FROM invoices i JOIN users u ON i.user_id = u.id ORDER BY i.created_at DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->getPdo()->prepare('SELECT i.*, u.fullname AS user_name, (SELECT SUM(total) FROM invoice_items WHERE invoice_id = i.id) AS total_amount FROM invoices i JOIN users u ON i.user_id = u.id WHERE i.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getItems(int $invoiceId): array
    {
        $stmt = $this->db->getPdo()->prepare('SELECT ii.*, p.name AS product_name FROM invoice_items ii JOIN products p ON ii.product_id = p.id WHERE ii.invoice_id = ?');
        $stmt->execute([$invoiceId]);
        return $stmt->fetchAll();
    }

    public function create(array $data, int $userId): bool
    {
        $pdo = $this->db->getPdo();
        $pdo->beginTransaction();

        $stmt = $pdo->prepare('INSERT INTO invoices (customer_name, user_id, created_at) VALUES (?, ?, NOW())');
        $stmt->execute([$data['customer_name'], $userId]);
        $invoiceId = (int) $pdo->lastInsertId();

        $stmtItem = $pdo->prepare('INSERT INTO invoice_items (invoice_id, product_id, price, quantity, total) VALUES (?, ?, ?, ?, ?)');

        foreach ($data['items'] as $item) {
            $product = $this->product->find((int) $item['product_id']);
            if (!$product) {
                $pdo->rollBack();
                return false;
            }

            $quantity = (int) $item['quantity'];
            if ($quantity <= 0 || $quantity > $product['quantity']) {
                $pdo->rollBack();
                return false;
            }

            $total = $quantity * $item['price'];
            $stmtItem->execute([$invoiceId, $product['id'], $item['price'], $quantity, $total]);

            if (!$this->product->adjustStock($product['id'], $quantity, 'exit', $userId, 'Facturation')) {
                $pdo->rollBack();
                return false;
            }
        }

        $pdo->commit();
        return true;
    }
}
