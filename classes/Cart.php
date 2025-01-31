<?php

//require_once "../tools/db.php"; // Përfshi lidhjen me databazën
require_once __DIR__ . "/../tools/db.php";


class Cart extends Database {

    // Shto një produkt në shportë
    public function addToCart($user_id, $product_id, $quantity = 1) {
        $query = "INSERT INTO cart (user_id, product_id) VALUES (?, ?) 
                  ON DUPLICATE KEY UPDATE product_id = VALUES(product_id)";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $user_id, $product_id);
        return $stmt->execute();
    }
    

    // Merr produktet në shportë për një përdorues specifik
    public function getCartItems($user_id) {
        $query = "
            SELECT p.name, p.price, c.quantity 
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Fshij një produkt nga shporta
    public function removeFromCart($user_id, $product_id) {
        $query = "DELETE FROM cart WHERE user_id = ? AND product_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $product_id);
        return $stmt->execute();
    }

    // Finalizo shportën (p.sh., boshatis shportën pas pagesës)
    public function checkout($user_id) {
        $query = "DELETE FROM cart WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        return $stmt->execute();
    }
}

?>