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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $name = htmlspecialchars(trim($_POST['name']));
    $description = htmlspecialchars(trim($_POST['description']));
    $price = $_POST['price'];
    $category = $_POST['category'];

    // Menaxhimi i ngarkimit të imazhit
    $image = $_POST['existing_image']; // Vlera default është imazhi ekzistues
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = basename($_FILES['image']['name']);
        $targetPath = "../photos/" . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetPath);
    }

    $productController->updateProduct($id, $name, $description, $price, $image, $category);
    header("Location: dashboard.php");
    exit();
} elseif (isset($_GET['id'])) {
    $id = $_GET['id'];
    $product = $productController->getProductById($id);
    if (!$product) {
        echo "Produkti nuk u gjet.";
        exit();
    }
} else {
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
    <link rel="stylesheet" href="../css/EditUser.css">
    <link rel="stylesheet" href="../css/Footer.css">
    
    <title>Edit Product</title>
</head>
<body>
    <!-- HEADERI -->
   
    <div >
        <div class="headeri">
            <div class="logodi">
                <img class="logo" src="../photos/logo-aura.png" alt="logo">
            </div>
            <div class="navlog">
                <div class="navi">
                    <a href="homepage.php"><h3>Home</h3></a>
                    <a href="aboutus.html"><h3>About Us</h3></a>
                    <a href="Slider.html"><h3>Products</h3></a>
                    <a href="../cart.php"><i class="fa-solid fa-cart-shopping" style="color: #0e0e1b;"></i>

                </div>
                <div class="login2">
                    <img class="logologin" src="../photos/png-transparent-computer-icons-user-login-gender-miscellaneous-desktop-wallpaper-account-thumbnail-removebg-preview.png" alt="log in">
                    <a href="login.php"><h3>Log in</h3></a>
                </div>
            </div>
        </div>
    </div>
    <!-- (Përfshini kodin e header-it këtu) -->

    <h1>Edit Product</h1>
    <form action="edit_product.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        <br>
        <label>Description:</label>
        <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
        <br>
        <label>Price:</label>
        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
        <br>
        <label>Existing Image:</label>
        <img src="../photos/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="100">
        <br>
        <label>Change Image:</label>
        <input type="file" name="image" accept="image/*">
        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($product['image']); ?>">
        <br>
        <label>Category:</label>
        <select name="category" required>
            <option value="skin" <?php if ($product['category'] === 'skin') echo 'selected'; ?>>Skin</option>
            <option value="eye" <?php if ($product['category'] === 'eye') echo 'selected'; ?>>Eye</option>
            <option value="lips" <?php if ($product['category'] === 'lips') echo 'selected'; ?>>Lips</option>
            <option value="face" <?php if ($product['category'] === 'face') echo 'selected'; ?>>Face</option>
        </select>
        <br>
        <button type="submit">Update Product</button>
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

