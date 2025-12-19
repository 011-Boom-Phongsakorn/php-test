<?php

require_once __DIR__ . '/../config/config.php';

class Major
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM major");
        return $stmt->fetchAll();
    }
}