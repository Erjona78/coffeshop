<?php
class Contact
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO contact_submissions (name, email, phone, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'] ?? '',
            $data['message'] ?? ''
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM contact_submissions ORDER BY created_at DESC")->fetchAll();
    }
}
