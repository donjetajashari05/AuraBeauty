<?php
require_once "../tools/db.php";
require_once "../classes/UserController.php";
require_once "../classes/SessionManager.php";

SessionManager::startSession();

if (!SessionManager::getSession('role') || SessionManager::getSession('role') !== 'admin') {
    header("Location: ../Index/login.php");
    exit();
}

$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();
$userController = new UserController($dbConnection);

// Fshi përdoruesin sipas ID-së
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $userController->deleteUser($id);
    header("Location: dashboard.php");
    exit();
}
?>