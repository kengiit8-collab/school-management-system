<?php

declare(strict_types=1);

final class DbResult
{
    public function __construct(private mysqli_result|bool $result)
    {
    }

    public function fetch(): ?array
    {
        if (!$this->result instanceof mysqli_result) {
            return null;
        }

        $row = $this->result->fetch_assoc();
        return $row ?: null;
    }

    public function fetchAll(): array
    {
        if (!$this->result instanceof mysqli_result) {
            return [];
        }

        return $this->result->fetch_all(MYSQLI_ASSOC);
    }

    public function fetchColumn(int $column = 0): mixed
    {
        if (!$this->result instanceof mysqli_result) {
            return false;
        }

        $row = $this->result->fetch_array(MYSQLI_NUM);
        return $row[$column] ?? false;
    }
}

final class DbStatement
{
    private mysqli_stmt $stmt;
    private array $parameterNames = [];

    public function __construct(private mysqli $mysqli, string $sql)
    {
        $preparedSql = preg_replace_callback('/:[a-zA-Z_][a-zA-Z0-9_]*/', function (array $matches): string {
            $this->parameterNames[] = substr($matches[0], 1);
            return '?';
        }, $sql);

        $this->stmt = $this->mysqli->prepare($preparedSql);
    }

    public function execute(array $params = []): bool
    {
        if ($this->parameterNames) {
            $values = [];
            foreach ($this->parameterNames as $name) {
                $values[] = $params[$name] ?? null;
            }

            $types = '';
            foreach ($values as $value) {
                $types .= is_int($value) ? 'i' : (is_float($value) ? 'd' : 's');
            }

            $refs = [];
            foreach ($values as $key => $value) {
                $refs[$key] = &$values[$key];
            }
            $this->stmt->bind_param($types, ...$refs);
        }

        return $this->stmt->execute();
    }

    public function fetch(): ?array
    {
        $result = $this->stmt->get_result();
        if (!$result) {
            return null;
        }

        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    public function fetchAll(): array
    {
        $result = $this->stmt->get_result();
        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

final class DbConnection
{
    private mysqli $mysqli;

    public function __construct(array $config)
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->mysqli = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database'],
            (int) $config['port']
        );
        $this->mysqli->set_charset($config['charset']);
    }

    public function query(string $sql): DbResult
    {
        return new DbResult($this->mysqli->query($sql));
    }

    public function prepare(string $sql): DbStatement
    {
        return new DbStatement($this->mysqli, $sql);
    }

    public function lastInsertId(): string
    {
        return (string) $this->mysqli->insert_id;
    }
}

function db(): DbConnection
{
    static $db = null;

    if ($db instanceof DbConnection) {
        return $db;
    }

    global $config;
    $db = new DbConnection($config['db']);

    return $db;
}
