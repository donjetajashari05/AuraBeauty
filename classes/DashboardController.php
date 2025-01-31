<?php
require_once "../tools/db.php";
require_once "UserController.php";

class DashboardController {
    private $userController;

    public function __construct($dbConnection) {
        $this->userController = new UserController($dbConnection);
    }

    // Merr të gjithë përdoruesit për dashboard
    public function getAllUsers() {
        return $this->userController->getAllUsers();
    }
}
?>