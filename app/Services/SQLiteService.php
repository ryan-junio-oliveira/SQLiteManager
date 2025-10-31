<?php

namespace App\Services;

use PDO;
use PDOException;
use Exception;

class SQLiteService
{
    private ?PDO $pdo = null;
    private ?string $dbPath = null;

    public function connect(string $dbPath): bool
    {
        try {
            $this->pdo = new PDO("sqlite:" . $dbPath);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->dbPath = $dbPath;
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function disconnect(): void
    {
        $this->pdo = null;
        $this->dbPath = null;
    }

    public function getTables(): array
    {
        if (!$this->pdo) return [];

        $stmt = $this->pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getTableSchema(string $table): array
    {
        if (!$this->pdo) return [];

        $stmt = $this->pdo->query("PRAGMA table_info($table)");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTableData(string $table, int $limit = 100, int $offset = 0): array
    {
        if (!$this->pdo) return [];

        $stmt = $this->pdo->prepare("SELECT * FROM $table LIMIT ? OFFSET ?");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRowCount(string $table): int
    {
        if (!$this->pdo) return 0;

        $stmt = $this->pdo->query("SELECT COUNT(*) FROM $table");
        return (int) $stmt->fetchColumn();
    }

    public function executeQuery(string $query): array
    {
        if (!$this->pdo) return ['error' => 'No database connected'];

        try {
            $stmt = $this->pdo->query($query);
            if (stripos($query, 'SELECT') === 0) {
                return ['data' => $stmt->fetchAll(PDO::FETCH_ASSOC)];
            } else {
                return ['affected' => $stmt->rowCount()];
            }
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function insertRow(string $table, array $data): bool
    {
        if (!$this->pdo) return false;

        $columns = implode(',', array_keys($data));
        $placeholders = str_repeat('?,', count($data) - 1) . '?';
        $stmt = $this->pdo->prepare("INSERT INTO $table ($columns) VALUES ($placeholders)");
        return $stmt->execute(array_values($data));
    }

    public function updateRow(string $table, array $data, string $where): bool
    {
        if (!$this->pdo) return false;

        $sets = [];
        foreach ($data as $key => $value) {
            $sets[] = "$key = ?";
        }
        $setStr = implode(',', $sets);
        $stmt = $this->pdo->prepare("UPDATE $table SET $setStr WHERE $where");
        return $stmt->execute(array_values($data));
    }

    public function deleteRow(string $table, string $where): bool
    {
        if (!$this->pdo) return false;

        $stmt = $this->pdo->prepare("DELETE FROM $table WHERE $where");
        return $stmt->execute();
    }

    public function exportTableToCSV(string $table): string
    {
        if (!$this->pdo) return '';

        $data = $this->getTableData($table, PHP_INT_MAX);
        if (empty($data)) return '';

        $csv = '';
        // Headers
        $csv .= implode(',', array_keys($data[0])) . "\n";
        // Data
        foreach ($data as $row) {
            $csv .= implode(',', array_map(function($value) {
                return '"' . str_replace('"', '""', $value) . '"';
            }, $row)) . "\n";
        }
        return $csv;
    }

    public function exportTableToSQL(string $table): string
    {
        if (!$this->pdo) return '';

        $schema = $this->getTableSchema($table);
        $data = $this->getTableData($table, PHP_INT_MAX);

        $sql = "CREATE TABLE $table (\n";
        $cols = [];
        foreach ($schema as $col) {
            $cols[] = "  {$col['name']} {$col['type']}" . ($col['notnull'] ? ' NOT NULL' : '') . ($col['dflt_value'] ? " DEFAULT {$col['dflt_value']}" : '');
        }
        $sql .= implode(",\n", $cols) . "\n);\n\n";

        foreach ($data as $row) {
            $values = [];
            foreach ($row as $value) {
                $values[] = is_null($value) ? 'NULL' : $this->pdo->quote($value);
            }
            $sql .= "INSERT INTO $table VALUES (" . implode(',', $values) . ");\n";
        }

        return $sql;
    }

    public function importCSV(string $table, string $csvContent): bool
    {
        if (!$this->pdo) return false;

        $lines = explode("\n", trim($csvContent));
        if (empty($lines)) return false;

        $headers = str_getcsv($lines[0]);
        array_shift($lines);

        $this->pdo->beginTransaction();
        try {
            foreach ($lines as $line) {
                if (empty(trim($line))) continue;
                $data = str_getcsv($line);
                if (count($data) !== count($headers)) continue;
                $row = array_combine($headers, $data);
                $this->insertRow($table, $row);
            }
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}