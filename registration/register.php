<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/CSS" href="styleRegister.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,400;0,600;1,200;1,400;1,600&display=swap" rel="stylesheet">
    <title>Register</title>
</head>
<body>
    <header>
        <a href="../index.php"><img src="../images/LogoTeksPutih.png"></a>
    </header>
    <div class="container">
        <h2>Sign Up</h2>
        <form action="register_handler.php" method="POST">
            <input type="text" id="username" name="username" placeholder="Username" required>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <input type="password" id="cpassword" name="cpassword" placeholder="Confirm Password" required>
            <div id="passwordError" style="color:red;font-size:12px;"></div>
            <a href="../login/login.php"><p>Sudah punya akun? Login disini!</p></a>
            <input type="submit" value="Sign Up">
        </form>
    </div>
</body>
<script>
    document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector("form");
    const passwordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById("cpassword");
    const passwordError = document.getElementById("passwordError");

    form.addEventListener("submit", function(event) {
        // Clear error message
        passwordError.textContent = '';

        // Check if both passwords match
        if (passwordInput.value !== confirmPasswordInput.value) {
            // Prevent form submission
            event.preventDefault();
            // Display error message
            passwordError.textContent = 'Password tidak sama.';
        }
    });
});
</script>
</html>