<?php 
    require_once "../classes/SessionManager.php";
    SessionManager::startSession();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Beaty</title>
    <link rel="stylesheet" href="../css/HomePage.css">
    <link rel="stylesheet" href="../css/Footer.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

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

    <!-- HOME -->
    <div class="home">
        <div class="hometext">
            <h1>Beauty, Redefined by You</h1>
            <p> Discover high-quality makeup products designed to <br> enhance your natural glow and let your individuality shine.</p>
            <a href="Slider.html" class="btn">View Products</a>
        </div>
    </div>

    <!--CARDS-->
    <div class="allcards">
        
        <h1>Our Best Selling Makeup Products </h1>
        <div class="cardss">
            <div class="card">
                <img src="../photos/mostwanted1.png" alt="Card Image">
                <div class="card-content">
                    <h2 class="card-title">Mini Blush & Luminize Trio</h2>
                    <p class="card-description">TA weightless, long-lasting liquid blush that blends and builds beautifully for a soft, healthy flush. Available in both matte and dewy finishes.</p>
                    <a href="Face.php" class="card-button">Learn More</a>
                </div>
            </div>
            <form>
            <div class="card">
                <img src="../photos/mostwanted2.png" alt="Card Image">
                <div class="card-content">
                    <h2 class="card-title">Selena’s Essential Eye Duo</h2>
                    <p class="card-description">A classic smokey eye, featuring a full-size All of the Above Weightless Eyeshadow Stick , and a mini Perfect Strokes Volumizing Mascara.</p>
                    <a href="Eyeshadow.php" class="card-button">Learn More</a>
                </div>
            </div>
            </form>
    
            <div class="card">
                <img src="../photos/mostwanted3.png" alt="Card Image">
                <div class="card-content">
                    <h2 class="card-title">Find Comfort Mini Lotion</h2>
                    <p class="card-description">A gift-worthy set of body care essentials, featuring a mini lightweight body lotion and a new,  travel fragrance spray, uplifting Find Comfort scent.</p>
                    <a href="Skin.php" class="card-button">Learn More</a>
                </div>
            </div>
    </div>
    <!--BOX PARAGRAF-->
    <div class="boxx">
        <div class="boxelements">
            <img src="../photos/rare.png" alt="rare">
            <div class="paratext">
                <h2>What makes us rare?</h2>
            <p>Together we’re building a safe, welcoming space in beauty and beyond. <br>
                This is makeup made to feel good in, without hiding what makes you unique.<br>
                And it’s all vegan and cruelty free.</p>
            </div>  
        </div>
    </div>

    <!--BIG SHADE RANGE-->

    <div class="shaderange">
        <h1>
            Big Shade Range
        </h1>
        <div class="shadefotot">
            <img class="fototvogla" src="../photos/Shaderange1.jpg" alt="shade range1">
            <img class="fototmadhe" src="../photos/Shaderange2.jpg" alt="shade range2">
            <img class="fototvogla" src="../photos/Shaderange3.jpg" alt="shade range3">
        </div>
        <div class="rangecon">
            <img class="fototrange" src="../photos/Shaderange4.jpg" alt="Shaderange4">
        </div>
        
    </div>

    <!--ABOUT US-->

    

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
                        <li><a href="homepage.php">Home</a></li>
                        <li><a href="aboutus.html">About Us</a></li>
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