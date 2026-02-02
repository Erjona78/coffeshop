<?php
class Menu
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM menu_items ORDER BY id ASC")->fetchAll();
    }

    public function create(array $data, ?int $userId = null): int
    {
        $stmt = $this->db->prepare("INSERT INTO menu_items (name, description, price, old_price, image, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['description'] ?? '',
            $data['price'],
            $data['old_price'] ?? null,
            $data['image'] ?? null,
            $userId
        ]);
        return (int) $this->db->lastInsertId();
    }
}
