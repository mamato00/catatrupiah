<?php
session_start();
include '../includes/db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture'])) {
    $userId = $_SESSION['user_id'];

    // Ambil jalur foto profil lama
    $sql = "SELECT profile_picture FROM users WHERE id = :user_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId]);
    $user = $stmt->fetch();
    $oldProfilePicture = $user['profile_picture'];

    // Direktori tempat menyimpan gambar
    $targetDir = "../uploads/profile_pictures/";
    $imageFileType = strtolower(pathinfo(basename($_FILES["profile_picture"]["name"]), PATHINFO_EXTENSION));

    // Generate unique file name
    $uniqueFileName = uniqid('profile_', true) . '.' . $imageFileType;
    $targetFilePath = $targetDir . $uniqueFileName;

    $uploadOk = 1;

    // Periksa apakah file gambar adalah gambar nyata atau palsu
    $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
    }

    // Periksa ukuran file (contoh: tidak lebih dari 2MB)
    if ($_FILES["profile_picture"]["size"] > 2000000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Perbolehkan format gambar tertentu
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Periksa apakah $uploadOk bernilai 0 karena kesalahan
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    } else {
        // Jika semuanya baik, coba unggah file
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $targetFilePath)) {
            // Hapus foto profil lama jika bukan default
            if ($oldProfilePicture && $oldProfilePicture != '../uploads/default_profile_picture.png') {
                if (file_exists($oldProfilePicture)) {
                    unlink($oldProfilePicture);
                }
            }

            // Simpan jalur file ke basis data
            $sql = "UPDATE users SET profile_picture = :profile_picture WHERE id = :user_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['profile_picture' => $targetFilePath, 'user_id' => $userId]);

            echo "<script>alert('Upload Success...');
            window.location = 'main.php'</script>";
        } else {
            echo "<script>alert('Something went wrong...');
            window.location = 'main.php'</script>";
        }
    }
}
?>
