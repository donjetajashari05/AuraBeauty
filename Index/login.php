<?php
require_once "../tools/db.php";
require_once "../classes/User.php";
require_once "../classes/SessionManager.php";

SessionManager::startSession();


$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();
$user = new User($dbConnection);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];

    if ($user->login($username, $password)) {
        exit(); // Ridrejtimi ndodh brenda funksionit login
    } else {
        echo "Invalid username or password.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="../css/HomePage.css">
    <link rel="stylesheet" href="../css/LogIn.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!--HEADER-->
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
                    </a>
                </div>
                <div class="login2">
                    <img class="logologin" src="../photos/png-transparent-computer-icons-user-login-gender-miscellaneous-desktop-wallpaper-account-thumbnail-removebg-preview.png" alt="log in">
                    <a href="login.php"><h3>Log in</h3></a>
                </div>
            </div>
        </div>
    </div>

    <div class="bodey">
        <div class="container">
            <form id="form" action="login.php" method="post">
                <fieldset>

                  <legend> <img class="avatar" src="../photos/undraw_Female_avatar_efig.png"></legend> 
                    <h2>Welcome</h2>

                    

                   <div class="input-div one focus">
                        <div class="i">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <label>Username</label>
                            <input id="username" class="input" type="text" name="username">
                            <div class="error" style="display: none; color: red;"></div>
                        </div>
                    </div>

                    <div class="input-div focus two">
                        <div class="i">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <label>Password</label>
                            <input id="password" class="input" type="password" name="password">
                            <div class="error" style="display: none; color: red;"></div>
                        </div>
                    </div>

                    <a class="donthave" href="signup.php">Don't have an account? Sign Up</a>
                    <input type="submit" class="btn" value="Login" name="login">
                </fieldset>
            </form>
        </div>
    </div>
</body>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    var loginForm = document.getElementById("form");

    loginForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent default form submission

        // Function to validate the form
        function validateForm() {
            var username = document.getElementById("username").value.trim();
            var password = document.getElementById("password").value.trim();

            var usernameRegex = /^[A-Za-z0-9]{3,}$/; // At least 3 characters, letters and numbers
            var passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*?&]{8,15}$/; // At least one letter, one number, 8-15 characters
            var formIsValid = true;

            resetErrors(); // Clear existing errors

            if (!username.match(usernameRegex)) {
                showError("username", "Username must be at least 3 characters long and can include letters and numbers.");
                formIsValid = false;
            }


            if (!password.match(passwordRegex)) {
                showError("password", "Password must be 8-15 characters long and include at least one letter and one number.");
                formIsValid = false;
            }


            return formIsValid;
        }

        // Function to show errors
        function showError(fieldName, errorMessage) {
            var errorElement = document.querySelector(`#${fieldName} + .error`);
            if (errorElement) {
                errorElement.style.display = "block";
                errorElement.textContent = errorMessage;
            }
        }

        // Function to reset existing errors
        function resetErrors() {
            var errorElements = document.querySelectorAll(".error");
            errorElements.forEach(function (element) {
                element.style.display = "none";
                element.textContent = "";
            });
        }

        // Execute validation
        if (!validateForm()) {
            return; // Do not submit the form if there are errors
        }

        alert("Form submitted successfully!");
        loginForm.submit(); // Submit the form if valid
    });
});
</script>
</html>