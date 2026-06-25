<?php
/**
 * GradeCTF - Database Wrapper Class
 */

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        require_once __DIR__ . '/../config/database.php';
        $this->pdo = $pdo;
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->pdo;
    }

    public function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetch(string $sql, array $params = []): ?array {
        $stmt = $this->query($sql, $params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function fetchAll(string $sql, array $params = []): array {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function insert(string $table, array $data): int {
        $columns = implode(', ', array_keys($data));
        $placeholders = [];
        $values = [];
        foreach ($data as $key => $value) {
            if ($value === null) {
                $placeholders[] = 'NULL';
            } else {
                $placeholders[] = '?';
                $values[] = $value;
            }
        }
        $sql = "INSERT INTO $table ($columns) VALUES (" . implode(', ', $placeholders) . ")";
        $this->query($sql, $values);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(string $table, array $data, string $where, array $whereParams = []): bool {
        $set = implode(', ', array_map(fn($col) => "$col = ?", array_keys($data)));
        $sql = "UPDATE $table SET $set WHERE $where";
        $params = array_merge(array_values($data), $whereParams);
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount() > 0;
    }

    public function delete(string $table, string $where, array $params = []): bool {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount() > 0;
    }

    public function count(string $table, string $where = "1", array $params = []): int {
        $sql = "SELECT COUNT(*) as cnt FROM $table WHERE $where";
        $result = $this->fetch($sql, $params);
        return (int) ($result['cnt'] ?? 0);
    }
}
