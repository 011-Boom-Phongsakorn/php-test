<?php

require_once __DIR__ . '/../config/config.php';

class Student
{
    private PDO $db;

    public function __construct()
    {
        try {
            $this->db = Database::conn();
        } catch (PDOException $e) {
            // If the connection fails, we can't continue.
            // You could log this error and show a generic error page.
            die("Database connection failed: " . $e->getMessage());
        }
    }

    // find by id
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT s.*, m.majorName FROM student s LEFT JOIN major m ON s.majorId = m.majorId WHERE s.id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function all(?string $search = null): array
    {
        $baseSql = "SELECT s.*, m.majorName
                    FROM student s
                    LEFT JOIN major m ON s.majorId = m.majorId";

        if ($search) {
            $sql = "{$baseSql}
                    WHERE s.username LIKE :q OR s.email LIKE :q OR s.year LIKE :q OR m.majorName LIKE :q
                    ORDER BY s.id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':q' => "%{$search}%"]);
            return $stmt->fetchAll();
        }

        $sql = "{$baseSql} ORDER BY s.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // create
    public function create(array $data): void
    {
        $sql = "INSERT INTO student (username, email, year, majorId)
                VALUES (:username, :email, :year, :majorId)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':year' => $data['year'],
            ':majorId' => $data['majorId'],
        ]);
    }

    // check email
    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = $this->db->prepare("SELECT id FROM student WHERE email = :email AND id != :id LIMIT 1");
            $stmt->execute([':email' => $email, ':id' => $ignoreId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM student WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
        }
        return (bool) $stmt->fetch();
    }

    // count students
    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS c FROM student");
        return (int) $stmt->fetch()['c'];
    }

    // update by id
    public function update(int $id, array $data): void
    {
        $sql = "UPDATE student
                SET username = :username,
                    email = :email,
                    year = :year,
                    majorId = :majorId
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':year' => $data['year'],
            ':majorId' => $data['majorId'],
        ]);
    }

    // delete
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM student WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}

