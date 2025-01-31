<?php
require_once "../tools/db.php";
require_once "../classes/ProductController.php";
//require_once "../productsData/products_skin.php";

// Krijo një instancë të lidhjes me bazën e të dhënave
$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();

// Krijo një instancë të ProductController
$productController = new ProductController($dbConnection);

// Merr të gjitha produktet e kategorisë 'lips'
$products = $productController->getProductsByCategory('lips');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Beauty</title>
    <link rel="stylesheet" href="../css/HomePage.css">
    <link rel="stylesheet" href="../css/Slider.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

</head>
<body>

    <!-- HEADERI-->    
    <div>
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
                    <a href="Login.html"><h3>Log in</h3></a>
                </div>
            </div>
        </div>
    </div>

    <div class="allcards" style="margin-bottom:12px">
        <div class="cardss">
            <?php foreach ($products as $product) : ?>
                <div class="card">
                    <img src="../photos/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="card-content">
                        <h2 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h2>
                        <p class="card-description"><?php echo htmlspecialchars($product['description']); ?></p>
                        <p class="card-price"><?php echo htmlspecialchars($product['price']); ?>€</p>
                        <form action="../add_to_cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="card-button">Add to cart</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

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

</body>
</html>
