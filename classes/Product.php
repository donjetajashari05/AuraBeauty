<?php
//require_once "../tools/db.php"; // Përfshi klasën Database
require_once __DIR__ . "/../tools/db.php";

class Product {
    private $db;
    private $conn;

    public function __construct() {
        // Krijo instancë të klasës Database dhe merr lidhjen
        $this->db = new Database('localhost', 'root', '', 'aurabeauty1');
        $this->conn = $this->db->getConnection();
    }

    // Merr të gjithë produktet nga databaza
    public function getAllProducts() {
        $query = "SELECT * FROM products";
        $result = $this->conn->query($query);

        if (!$result) {
            die("Query failed: " . $this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
    // Shto një produkt të ri
    public function addProduct($name, $price) {
        $query = "INSERT INTO products (name, price) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sd", $name, $price);
        return $stmt->execute();
    }

    // Merr të gjithë produktet

    // Merr një produkt nga ID
    public function getProductById($id) {
        $query = "SELECT * FROM products WHERE id = ?";
        $stmt = $this->connection->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Përditëso një produkt
    public function updateProduct($id, $name, $price) {
        $query = "UPDATE products SET name = ?, price = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sdi", $name, $price, $id);
        return $stmt->execute();
    }

    // Fshij një produkt
    public function deleteProduct($id) {
        $query = "DELETE FROM products WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}

?>
