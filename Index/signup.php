<?php

include "../tools/db.php";
include "../classes/User.php";
require_once "../classes/SessionManager.php";

session_start();

$database = new Database('localhost', 'root', '', 'aurabeauty1');
$dbConnection = $database->getConnection();
$user = new User($dbConnection);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmpassword'];

    $user->register($username, $email, $password, $confirmPassword);
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="../css/SignUp.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!--HEADER-->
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
                    <a href="login.php"><h3>Log in</h3></a>
                </div>
            </div>
        </div>
    </div>

    <div class="bodey">
        <div class="container">
            
            <form id="form" action="signup.php" method="post">
                <fieldset>
                    <legend>Sign Up</legend>
                    <div class="input-div one focus">
                        <div class="i">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <label>Username</label>
                            <input id="username" class="input" name="username" type="text">
                            <div class="error" style="display: none; color: red;"></div>
                        </div>
                    </div>

                    <div class="input-div one focus">
                        <div class="i">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <label>Email</label>
                            <input id="email" class="input" name="email" type="text">
                            <div class="error" style="display: none; color: red;"></div>
                        </div>
                    </div>

                    <div class="input-div focus two">
                        <div class="i">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <label>Password</label>
                            <input id="password" class="input" name="password" type="password">
                            <div class="error" style="display: none; color: red;"></div>
                        </div>
                    </div>

                    <div class="input-div focus two">
                        <div class="i">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div>
                            <label>Confirm Password</label>
                            <input id="confirmpassword" class="input" name="confirmpassword" type="password">
                            <div class="error" style="display: none; color: red;"></div>
                        </div>
                    </div>

                    <a href="login.php">Already have an account? Log in</a>
                    <input type="submit" class="btn" value="Sign Up" name="signup">
                </fieldset>
            </form>
        </div>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
    var loginForm = document.getElementById("form");

    loginForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent default form submission

        // Function to validate the form
        function validateForm() {
            var username = document.getElementById("username").value.trim();
            var email = document.getElementById("email").value.trim();
            var password = document.getElementById("password").value.trim();
            var confirmPassword = document.getElementById("confirmpassword").value.trim();

            var usernameRegex = /^[A-Za-z0-9]{3,}$/; // At least 3 characters, letters and numbers
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Basic email validation
            var passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*?&]{8,15}$/; // At least one letter, one number, 8-15 characters
            var formIsValid = true;

            resetErrors(); // Clear existing errors

            if (!username.match(usernameRegex)) {
                showError("username", "Username must be at least 3 characters long and can include letters and numbers.");
                formIsValid = false;
            }

            if (!email.match(emailRegex)) {
                showError("email", "Email is not valid!");
                formIsValid = false;
            }

            if (!password.match(passwordRegex)) {
                showError("password", "Password must be 8-15 characters long and include at least one letter and one number.");
                formIsValid = false;
            }

            if (password !== confirmPassword) {
                showError("confirmpassword", "Passwords do not match!");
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
</body>
</html>
