<?php
class Review
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM reviews ORDER BY id ASC")->fetchAll();
    }
}
