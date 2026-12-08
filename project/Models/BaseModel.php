<?php
/**
 * Model dasar: berisi operasi CRUD generik berbasis PDO prepared statement.
 * Model turunan cukup mendefinisikan $table, $pk, dan $fields.
 * Model HANYA berurusan dengan database, tidak tahu apa pun soal tampilan.
 */
abstract class BaseModel
{
    protected PDO $db;
    protected string $table;
    protected string $pk;
    /** @var string[] kolom yang boleh diisi (di luar primary key) */
    protected array $fields = [];

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getFields(): array
    {
        return $this->fields;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$this->pk} DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->pk} = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $cols = implode(', ', $this->fields);
        $params = implode(', ', array_map(fn($f) => ':' . $f, $this->fields));
        $stmt = $this->db->prepare("INSERT INTO {$this->table} ({$cols}) VALUES ({$params})");
        return $stmt->execute($this->bind($data));
    }

    public function update(int $id, array $data): bool
    {
        $set = implode(', ', array_map(fn($f) => "{$f} = :{$f}", $this->fields));
        $stmt = $this->db->prepare("UPDATE {$this->table} SET {$set} WHERE {$this->pk} = :__id");
        $params = $this->bind($data);
        $params[':__id'] = $id;
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->pk} = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    /** Petakan array data ke parameter bernama (:kolom => nilai) */
    protected function bind(array $data): array
    {
        $params = [];
        foreach ($this->fields as $field) {
            $params[':' . $field] = $data[$field] ?? null;
        }
        return $params;
    }
}
