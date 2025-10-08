<?php
include 'db_config.php';

// Load user data
if (isset($_SESSION['username']) && isset($_SESSION['user_id'])) {
    $username = $_SESSION['username'];
    $userId = $_SESSION['user_id'];
    $sql = "SELECT profile_picture FROM users WHERE id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    $user = $stmt->fetch();
    $profilePicture = $user['profile_picture'] ? $user['profile_picture'] : '../uploads/default_profile_picture.png';
} else {
    echo "<script>alert('You are not logged in!')
    window.location = '../action/logout_action.php'</script>";
}