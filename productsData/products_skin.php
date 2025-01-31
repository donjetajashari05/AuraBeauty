<?php
require_once "../tools/db.php";
require_once "../classes/ProductController.php";

$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();
$productController = new ProductController($dbConnection);

// Merr të gjitha produktet e kategorisë 'Skin'
$products = $productController->getProductsByCategory('skin');
?>