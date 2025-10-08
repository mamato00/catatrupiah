<?php
include '../includes/db_config.php';

 if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $cpassword = htmlspecialchars($_POST['cpassword']);

    //Validasi tambahan di sisi server
    if(empty($username)||empty($email)||empty($password)||empty($cpassword)) {
        echo '<script>alert("Semua field harus terisi"); 
        window.location.href = "register.php";</script>';
    } else if(!preg_match('/^[A-Za-z0-9\s]+$/', $username)){ //validasi username hanya huruf dan angka
        echo '<script>alert("username hanya mengandung huruf dan angka"); 
        window.location.href = "register.php";</script>';
    } else if(strlen($username) > 30) {
        echo '<script>alert("Maksimal username 30 huruf"); 
        window.location.href = "register.php";</script>';
    } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<script>alert("Email tidak valid"); 
        window.location.href = "register.php";</script>';
    } else if($password != $cpassword){
        echo '<script>alert("Password tidak sama"); 
        window.location.href = "register.php";</script>';
    } else if(!username_taken($pdo, $username)) {
        $sql = "INSERT INTO users(username, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([$username, $email, md5($password)]);
            echo '<script>alert("Akun berhasil dibuat!");
                    window.location.href = "../login/login.php";
                </script>';
            }
        catch (PDOException $e){
            echo '<script>alert("Something went wrong :( \n' . $e->getMessage(). '")
            window.location.href = "../login/login.php";
            </script>';
        }
    } else {
        echo '<script>alert("Username sudah ada"); 
        window.location.href = "register.php";</script>';
    }
 } else {
    header("Location: ../index.php");
    die();
 }

 function username_taken(object $pdo, String $username) {
    $sql = "SELECT username FROM users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $result = $stmt->fetch();
        return $result;
}