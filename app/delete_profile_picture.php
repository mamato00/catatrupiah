<?php
session_start();
include '../includes/db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
    $userId = $_SESSION['user_id'];

    // Ambil jalur gambar profil pengguna dari basis data
    $sql = "SELECT profile_picture FROM users WHERE id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    $user = $stmt->fetch();

    // Periksa apakah pengguna memiliki gambar profil yang diunggah (bukan gambar default)
    if ($user && $user['profile_picture'] && $user['profile_picture'] != '../uploads/default_profile_picture.png') {
        // Hapus gambar dari server
        if (file_exists($user['profile_picture'])) {
            unlink($user['profile_picture']);
        }

        // Setel jalur gambar profil ke gambar default
        $defaultProfilePicture = '../uploads/default_profile_picture.png';
        $sql = "UPDATE users SET profile_picture = :profile_picture WHERE id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['profile_picture' => $defaultProfilePicture, 'user_id' => $userId]);

        echo "<script>alert('Delete Success...');
            window.location = 'main.php'</script>";
    } else {
        echo "<script>alert('No profile picture to be deleted...');
        window.location = 'main.php'</script>";
    }
}
?>
