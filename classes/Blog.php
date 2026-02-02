<?php
class Blog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM blogs ORDER BY created_at DESC")->fetchAll();
    }
}
