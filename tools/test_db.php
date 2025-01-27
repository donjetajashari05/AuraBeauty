<?php
require_once 'db.php';

try {
    $database = new Database();
    $db = $database->connect();
    echo "Database connected successfully!";
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>