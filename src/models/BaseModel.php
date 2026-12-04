<?php
// ============================================================
//  Modelo Base — CRUD genérico reutilizable
// ============================================================
abstract class BaseModel {
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all(string $orderBy = ''): array {
        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        return $this->db->query($sql)->fetchAll();
    }

    public function find(mixed $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findWhere(string $column, mixed $value): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$column} = ?"
        );
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    public function insert(array $data): string|false {
        $cols    = implode(', ', array_keys($data));
        $holders = implode(', ', array_fill(0, count($data), '?'));
        $stmt    = $this->db->prepare(
            "INSERT INTO {$this->table} ({$cols}) VALUES ({$holders})"
        );
        $stmt->execute(array_values($data));
        return $this->db->lastInsertId();
    }

    public function update(mixed $id, array $data): bool {
        $sets = implode(', ', array_map(fn($k) => "{$k} = ?", array_keys($data)));
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET {$sets} WHERE {$this->primaryKey} = ?"
        );
        return $stmt->execute([...array_values($data), $id]);
    }

    public function delete(mixed $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?"
        );
        return $stmt->execute([$id]);
    }

    public function count(string $where = '', array $params = []): int {
        $sql  = "SELECT COUNT(*) FROM {$this->table}";
        if ($where) $sql .= " WHERE {$where}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function paginate(int $page = 1, int $perPage = 20, string $where = '',
                              array $params = [], string $order = ''): array {
        $offset = ($page - 1) * $perPage;
        $total  = $this->count($where, $params);
        $sql    = "SELECT * FROM {$this->table}";
        if ($where) $sql .= " WHERE {$where}";
        if ($order) $sql .= " ORDER BY {$order}";
        $sql   .= " LIMIT {$perPage} OFFSET {$offset}";
        $stmt   = $this->db->prepare($sql);
        $stmt->execute($params);
        return [
            'data'       => $stmt->fetchAll(),
            'total'      => $total,
            'per_page'   => $perPage,
            'page'       => $page,
            'last_page'  => (int) ceil($total / $perPage),
        ];
    }

    protected function query(string $sql, array $params = []): array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function queryOne(string $sql, array $params = []): ?array {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row  = $stmt->fetch();
        return $row ?: null;
    }

    protected function execute(string $sql, array $params = []): bool {
        return $this->db->prepare($sql)->execute($params);
    }
}
