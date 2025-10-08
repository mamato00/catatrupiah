<?php
    session_start();
    include '../includes/db_config.php';

 if($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['username'])) {
    $sql = "SELECT * FROM users WHERE username=? AND password=?";
    $stmt = $pdo->prepare($sql);
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt->execute([$username, md5($password)]);
    $user = $stmt->fetch();
    if (!empty($user['username'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $user['role'];
        if($_SESSION['role'] == "user") {
            header("Location: ../app/main.php");
        } else if($_SESSION['role'] == "admin"){
            header("Location: ../app/admin/adminPage.php");
        }
    die();
    } else {
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch();
        if (!empty($user['username'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            header("Location: ../app/main.php");
        } else {
            echo '<script>alert("Username atau pasword salah!");
            window.location.href = "login.php";</script>';
        }
    }
} else {
    echo '<script>alert("Isi kolom username dan password!");
        window.location.href = "login.php";</script>';
}