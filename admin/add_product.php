<?php
require_once "../tools/db.php";
require_once "../classes/ProductController.php";
require_once "../classes/SessionManager.php";

SessionManager::startSession();

if (!SessionManager::getSession('role') || SessionManager::getSession('role') !== 'admin') {
    header("Location: ../Index/login.php");
    exit();
}

$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();
$productController = new ProductController($dbConnection);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $description = htmlspecialchars(trim($_POST['description']));
    $price = $_POST['price'];
    $category = $_POST['category'];

    // Menaxhimi i ngarkimit të imazhit
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = basename($_FILES['image']['name']);
        $targetPath = "../photos/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
    }

    // Shto produktin në databazë
    $productController->addProduct($name, $description, $price, $image, $category);

    // Ridrejto sipas kategorisë
    switch ($category) {
        case 'skin':
            header("Location: ../Index/Skin.php");
            exit();
        case 'lips':
            header("Location: ../Index/Lips.php");
            exit();
        case 'face':
            header("Location: ../Index/Face.php");
            exit();
        case 'eye':
            header("Location: ../Index/Eyeshadow.php");
            exit();
        default:
            header("Location: dashboard.php");
            exit();
    }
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
    <title>Add Product</title>
</head>
<body>
    <!-- HEADERI -->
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
    <!-- (Përfshini kodin e header-it këtu) -->

    <h1>Add New Product</h1>
    <form action="add_product.php" method="POST" enctype="multipart/form-data">
        <label>Name:</label>
        <input type="text" name="name" required>
        <br>
        <label>Description:</label>
        <textarea name="description" required></textarea>
        <br>
        <label>Price:</label>
        <input type="number" step="0.01" name="price" required>
        <br>
        <label>Image:</label>
        <input type="file" name="image" accept="image/*">
        <br>
        <label>Category:</label>
        <select name="category" required>
            <option value="skin">Skin</option>
            <option value="eye">Eye</option>
            <option value="lips">Lips</option>
            <option value="face">Face</option>
        </select>
        <br>
        <button type="submit">Add Product</button>
    </form>

    <!-- FOOTERI -->
    <div>
        <footer class="footer">
            <div class="footer-container">
                <div class="footer-about">
                    <img src="../photos/logo-aura.png" alt="Logo" class="footer-logo">
                    <p>Empowering confidence and creativity through <br> high-quality, inclusive products. Be yourself, be unique.</p>
                </div>
                <div class="footer-links">
                    <h3 class="h3footer">Quick Links</h3>
                    <ul>
                        <li><a href="homepage.php">Home</a></li>
                        <li><a href="aboutus.html">About Us</a></li>
                        <li><a href="Slider.html">Products</a></li>
                    </ul>
                </div>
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
    <!-- (Përfshini kodin e footer-it këtu) -->
</body>
</html>