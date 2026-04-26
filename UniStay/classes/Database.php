<?php
// Database class for handling all database operations

class Database {
    private static $instance = null;
    private $connection = null;

    private function __construct() {
        try {
            $this->connection = new mysqli(
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME,
                DB_PORT
            );

            if ($this->connection->connect_error) {
                throw new Exception('Connection failed: ' . $this->connection->connect_error);
            }

            $this->connection->set_charset('utf8mb4');
        } catch (Exception $e) {
            throw new Exception('Database Error: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->connection;
    }

    // Generic query execution
    public function query($sql) {
        $result = $this->connection->query($sql);
        if (!$result) {
            throw new Exception('Query Error: ' . $this->connection->error);
        }
        return $result;
    }

    // Prepared statement execution
    public function prepare($sql) {
        $stmt = $this->connection->prepare($sql);
        if (!$stmt) {
            throw new Exception('Prepare Error: ' . $this->connection->error);
        }
        return $stmt;
    }

    // Fetch single row
    public function fetchOne($sql) {
        $result = $this->query($sql);
        return $result->fetch_assoc();
    }

    // Fetch all rows
    public function fetchAll($sql) {
        $result = $this->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    // Execute insert/update/delete
    public function execute($sql) {
        $this->query($sql);
        return $this->connection->affected_rows;
    }

    // Get last insert ID
    public function lastInsertId() {
        return $this->connection->insert_id;
    }

    // Escape string
    public function escape($string) {
        return $this->connection->real_escape_string($string);
    }

    // Close connection
    public function close() {
        if ($this->connection) {
            $this->connection->close();
        }
    }

    // Destructor
    public function __destruct() {
        $this->close();
    }
}
