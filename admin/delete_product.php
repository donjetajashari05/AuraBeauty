<?php
require_once "../tools/db.php";
require_once "../classes/ProductController.php";
require_once "../classes/SessionManager.php";

SessionManager::startSession();

if (!SessionManager::getSession('role') || SessionManager::getSession('role') !== 'admin') {
    header("Location: ../Index/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $database = new Database('localhost', 'root', '', 'aurabeauty1');
    $dbConnection = $database->getConnection();
    $productController = new ProductController($dbConnection);

    $id = $_POST['id'];
    $productController->deleteProduct($id);

    header("Location: dashboard.php");
    exit();
} else {
    header("Location: dashboard.php");
    exit();
}
?>