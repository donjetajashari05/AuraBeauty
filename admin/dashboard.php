<?php
require_once "../tools/db.php";
require_once "../classes/DashboardController.php";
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
$dashboardController = new DashboardController($dbConnection);

// Merr të gjithë përdoruesit nga klasa DashboardController
$users = $dashboardController->getAllUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/HomePage.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/Footer.css">
    <title>Admin Dashboard</title>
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



    <h1>Admin Dashboard</h1>
    <a href="add_user.php">Add New User</a>
    <table border ="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['role']) ?></td>
                    <td>
                        <a href="edit_user.php?id=<?= $user['id'] ?>">Edit</a>
                        <a href="delete_user.php?id=<?= $user['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>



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