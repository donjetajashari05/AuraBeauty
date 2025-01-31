<?php
require_once __DIR__ . "/tools/db.php";
require_once "classes/Cart.php";
require_once "classes/SessionManager.php";

SessionManager::startSession();
$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();
$cart = new Cart($database);

$purchaseMessage = "";

// Kontrollo nëse është bërë kërkesë për të blerë produktet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['purchase'])) {
    // Gjenero një purchase_id unik për këtë blerje
    $query = "SELECT MAX(purchase_id) AS last_purchase_id FROM purchase";
    $stmt = $dbConnection->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    $newPurchaseId = ($row['last_purchase_id'] ?? 0) + 1; // Rritet vetëm për çdo blerje

    // Merr të gjitha produktet nga shporta
    $query = "SELECT product_id FROM cart";
    $stmt = $dbConnection->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $productId = $row['product_id'];
        
        // Shto në tabelën purchase me të njëjtin purchase_id
        $insertQuery = "INSERT INTO purchase (product_id, purchase_id) VALUES (?, ?)";
        $insertStmt = $dbConnection->prepare($insertQuery);
        $insertStmt->bind_param("ii", $productId, $newPurchaseId);
        $insertStmt->execute();
    }

    // Pasi të ruhet në tabelën purchase, pastro shportën
    $deleteQuery = "DELETE FROM cart";
    $deleteStmt = $dbConnection->prepare($deleteQuery);
    $deleteStmt->execute();

    $purchaseMessage = "Purchase successful!";
}

// Kontrollo nëse është bërë kërkesë për të fshirë një produkt nga shporta
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_cart_item'])) {
    $cartId = $_POST['remove_cart_item'];
    
    if ($cartId) {
        $deleteQuery = "DELETE FROM cart WHERE id = ? LIMIT 1";
        $deleteStmt = $dbConnection->prepare($deleteQuery);
        $deleteStmt->bind_param("i", $cartId);
        
        if ($deleteStmt->execute()) {
            echo "<script>alert('Product removed successfully!'); window.location.href = 'cart.php';</script>";
        } else {
            echo "<script>alert('Error removing product!');</script>";
        }
    }
    exit();
}

// Merr të gjitha produktet nga shporta
$query = "SELECT c.id AS cart_id, p.name, p.price FROM cart c JOIN products p ON c.product_id = p.id";
$stmt = $dbConnection->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

$cartItems = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cartItems[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="css/Cart.css">
    <link rel="stylesheet" href="css/HomePage.css">
    <link rel="stylesheet" href="css/Footer.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

</head>
<body>
    <!-- HEADERI-->    
    <div >
        <div class="headeri">
            <div class="logodi">
                <img class="logo" src="photos/logo-aura.png" alt="logo">
            </div>
            <div class="navlog">
                <div class="navi">
                    <a href="Index/homepage.php"><h3>Home</h3></a>
                    <a href="Index/aboutus.html"><h3>About Us</h3></a>
                    <a href="Index/Slider.html"><h3>Products</h3></a>
                    <a href="Index/cart.php"><i class="fa-solid fa-cart-shopping" style="color: #0e0e1b;"></i>
                </div>
                <div class="login2">
                    <img class="logologin" src="photos/png-transparent-computer-icons-user-login-gender-miscellaneous-desktop-wallpaper-account-thumbnail-removebg-preview.png" alt="log in">
                    <a href="Index/login.php"><h3>Log in</h3></a>
                </div>
            </div>
        </div>
    </div>




    <h1>Your Cart</h1>
    <?php if (!empty($purchaseMessage)) : ?>
        <p style="color: green; font-weight: bold;"> <?= $purchaseMessage ?> </p>
    <?php endif; ?>

    <?php if (empty($cartItems)) : ?>
        <p>Your cart is empty. <a href="Index/Slider.html">Browse Products</a></p>
    <?php else : ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>Product Name</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
            <?php foreach ($cartItems as $item) : ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>$<?= number_format($item['price'], 2) ?></td>
                    <td>
                        <form action="cart.php" method="POST">
                            <input type="hidden" name="remove_cart_item" value="<?= $item['cart_id'] ?>">
                            <button type="submit">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <!-- Butoni për të blerë produktet -->
        <form action="cart.php" method="POST" style="margin-top: 20px;">
            <input type="hidden" name="purchase" value="1">
            <button type="submit">Purchase</button>
        </form>
    <?php endif; ?>


    
    <div>
        <footer class="footer">
            <div class="footer-container">
                <!-- Rreshti 1: Logo dhe përshkrimi -->
                <div class="footer-about">
                    <img src="photos/logo-aura.png" alt="Logo" class="footer-logo">
                    <p>Empowering confidence and creativity through <br> high-quality, inclusive products. Be yourself, be unique.</p>
                </div>
    
                <!-- Rreshti 2: Lidhjet e shpejta -->
                <div class="footer-links">
                    <h3 class="h3footer">Quick Links</h3>
                    <ul>
                        <li><a href="Index/homepage.php">Home</a></li>
                        <li><a href="Index/aboutus.html">About Us</a></li>
                        <li><a href="Index/Slider.html">Products</a></li>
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
