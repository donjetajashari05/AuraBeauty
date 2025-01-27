<?php

class Database {
    private $connection;

    public function __construct($servername, $username, $password, $database) {
        $this->connection = new mysqli($servername, $username, $password, $database);
        if ($this->connection->connect_error) {
            die("Error failed to connect to MySQL: " . $this->connection->connect_error);
        }
    }

    public function getConnection() {
        return $this->connection;
    }

    public function closeConnection() {
        $this->connection->close();
    }
}

?>
