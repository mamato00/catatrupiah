<?php
    include '../includes/db_config.php';
    session_start();

    // Load user data
    if (isset($_SESSION['username']) && $userId = $_SESSION['user_id']) {
        $username = $_SESSION['username'];
        $userId = $_SESSION['user_id'];
        $userRole = $_SESSION['role'];
        $sql = "SELECT profile_picture FROM users WHERE id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $user = $stmt->fetch();
        $profilePicture = $user['profile_picture'] ? $user['profile_picture'] : '../uploads/default_profile_picture.png';
        if($userRole == 'user')
            header("Location: ../app/main.php");
        else 
            header("Location: ../app/admin/adminPage.php");
    }
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/CSS" href="styleLogin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,400;0,600;1,200;1,400;1,600&display=swap" rel="stylesheet">
    <title>Login</title>
</head>
<body>
    <header>
        <a href="../index.php"><img src="../images/LogoTeksPutih.png"></a>
    </header>
    <div class="container">
        <h2>Login</h2>
        <form action="login_handler.php" method="POST">
            <input type="text" id="username" name="username" placeholder="Username">
            <input type="password" id="password" name="password" placeholder="Password">
            <input type="submit" value="Login">
        </form>
        <a href="../registration/register.php"><p>Belum punya akun? Daftar sekarang juga!</p></a>
    </div>

</body>
</html>