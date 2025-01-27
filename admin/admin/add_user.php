<?php
require_once "../tools/db.php";
require_once "../classes/UserController.php";
require_once "../classes/SessionManager.php";

SessionManager::startSession();

// Kontrollo nëse përdoruesi është admin
if (!SessionManager::getSession('role') || SessionManager::getSession('role') !== 'admin') {
    header("Location: ../Index/login.php");
    exit();
}

// Krijo objektet e nevojshme
$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();
$userController = new UserController($dbConnection);

// Kontrollo nëse formulari është dorëzuar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Shto përdoruesin e ri duke përdorur UserController
    $userController->addUser($username, $email, $password, $role);

    // Kthehu në dashboard pas shtimit të suksesshëm
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/HomePage.css">
    <link rel="stylesheet" href="../css/AddUser.css">
    <link rel="stylesheet" href="../css/Footer.css">
    <title>Add User</title>
</head>
<body>
    <!-- HEADERI-->    
 <div >
        <div class="headeri">
            <div class="logodi">
                <img class="logo" src="../photos/logo-aura.png" alt="logo">
            </div>
            <div class="navlog">
                <div class="navi">
                    <a href="HomePage.html"><h3>Home</h3></a>
                    <a href="AboutUs.html"><h3>About Us</h3></a>
                    <a href="Slider.html"><h3>Products</h3></a>
                </div>
                <div class="login2">
                    <img class="logologin" src="../photos/png-transparent-computer-icons-user-login-gender-miscellaneous-desktop-wallpaper-account-thumbnail-removebg-preview.png" alt="log in">
                    <a href="Login.html"><h3>Log in</h3></a>
                </div>
            </div>
        </div>
    </div>

<!-- DASHBOARDDDDD -->
    <h1>Add New User</h1>
    <form action="add_user.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" required>
        <br>
        <label>Email:</label>
        <input type="email" name="email" required>
        <br>
        <label>Password:</label>
        <input type="password" name="password" required>
        <br>
        <label>Role:</label>
        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="client">Client</option>
        </select>
        <br>
        <button type="submit">Add User</button>
    </form>

    
    <!--FOOTERI-->

    <div>
        <footer class="footer">
            <div class="footer-container">
                <!-- Rreshti 1: Logo dhe përshkrimi -->
                <div class="footer-about">
                    <img src="../photos/logo-aura.png" alt="Logo" class="footer-logo">
                    <p>Empowering confidence and creativity through <br> high-quality, inclusive products. Be yourself, be unique.</p>
                </div>
    
                <!-- Rreshti 2: Lidhjet e shpejta -->
                <div class="footer-links">
                    <h3 class="h3footer">Quick Links</h3>
                    <ul>
                        <li><a href="HomePage.html">Home</a></li>
                        <li><a href="AboutUs.html">About Us</a></li>
                        <li><a href="Slider.html">Products</a></li>
                    </ul>
                </div>
    
                <!-- Rreshti 3: Kontaktet -->
                <div class="footer-contact">
                    <h3 class="h3footer">Contact Us</h3>
                    <ul>
                        <li><i class="fas fa-envelope"></i> support@aurabeauty.com</li>
                        <li><i class="fas fa-phone"></i> +383 45 678 876</li>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Aura Beauty Lane, NY</li>
                    </ul>
                </div>
            </div>
    
            <div class="footer-bottom">
                <p>© 2024 Aura Beauty. All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>