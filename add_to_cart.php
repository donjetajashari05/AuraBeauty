<?php

require_once "tools/db.php";
require_once "classes/Cart.php";
require_once "classes/SessionManager.php";

SessionManager::startSession();
$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();
$cart = new Cart($database);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    
    // Shto produktin në databazë direkt, pa pasur nevojë për user_id
    $query = "INSERT INTO cart (product_id) VALUES (?)";
    $stmt = $dbConnection->prepare($query);
    $stmt->bind_param("i", $product_id);
    if ($stmt->execute()) {
        header("Location: cart.php"); // Ridrejto direkt tek carta
        exit();
    } else {
        echo json_encode(["success" => false, "message" => "Database error: " . $stmt->error]);
        exit();
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit();
}
?>
