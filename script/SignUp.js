document.addEventListener("DOMContentLoaded", function () {
    var loginForm = document.getElementById("form");

    loginForm.addEventListener("submit", function (event) {
        event.preventDefault();

        function validateForm() {
            var username = document.getElementById("username").value;
            var email = document.getElementById("email").value;
            var password = document.getElementById("password").value;
            var confirmPassword = document.getElementById("confirmpassword").value; 
            var usernameRegex = /^[A-Z][a-zA-Z]*$/;
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var passwordRegex =  /^[A-Za-z]\w{7,14}$/;
            var formIsValid = true;

            resetErrors();

            if (!username.match(usernameRegex)) {
                showError('username', 'Username should start with an uppercase letter and contain only text.');
                formIsValid = false;
            }
            

            if (!email.match(emailRegex)) {
                showError('email', 'Please enter a valid email address.');
                formIsValid = false;
            }

            
          
            if (!password.match(passwordRegex)) {
                showError('password', 'Password should start with a letter and contain 7 to 15 characters.');
                formIsValid = false;
            }


            if (password !== confirmPassword) {
                showError("confirmpassword", "Passwords do not match.");
                formIsValid = false;
            }

            return formIsValid;
        }
        
        function showError(fieldName, errorMessage) {
            var errorElement = document.querySelector("#" + fieldName + " + .error");
            errorElement.textContent = errorMessage;
        }

        function resetErrors() {
            var errorElements = document.querySelectorAll(".error");
            errorElements.forEach(function (element) {
                element.textContent = "";
            });
        }


        if (!validateForm()) {
            return;
        }
    });
});