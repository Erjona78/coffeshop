<?php
class Content
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function get(string $page, string $section): ?string
    {
        $stmt = $this->db->prepare("SELECT content FROM site_content WHERE page_key = ? AND section_key = ?");
        $stmt->execute([$page, $section]);
        $row = $stmt->fetch();
        return $row ? $row['content'] : null;
    }
}
