<?php
session_start();
include '../../includes/db_config.php';
include '../../includes/check_login.php';

// Check if the user is an admin
if ($_SESSION['role'] !== 'admin') {
    echo "<script>alert('Anda bukan admin');
    window.location.href = 'logout_action.php'</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = $_POST['author'];
    $photo = null;

    // Handle file upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $photoTmpPath = $_FILES['photo']['tmp_name'];
        $photoName = basename($_FILES['photo']['name']);
        $photoSize = $_FILES['photo']['size'];
        $photoType = $_FILES['photo']['type'];
        $photoExtension = strtolower(pathinfo($photoName, PATHINFO_EXTENSION));
        
        // Specify the allowed file extensions
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        // Check if the file extension is allowed
        if (in_array($photoExtension, $allowedExtensions)) {
            // Directory where the file will be uploaded
            $uploadDir = '../../uploads/articles/';
            // Create the upload directory if it does not exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            // Full path to the new file
            $photoNewPath = $uploadDir . $photoName;

            // Move the file to the new location
            if (move_uploaded_file($photoTmpPath, $photoNewPath)) {
                $photo = 'uploads/articles/' . $photoName; // Store the relative path in the database
            } else {
                echo "Error: Failed to move the uploaded file.";
                exit();
            }
        } else {
            echo "Error: Only JPG, JPEG, PNG, and GIF files are allowed.";
            exit();
        }
    }

    try {
        $query = "INSERT INTO articles (title, content, author, photo) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$title, $content, $author, $photo]);
        echo "<script>alert('Success');
        window.location.href = '../admin/adminPage.php'</script>";
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "<script>alert('Invalid request method!');
        window.location.href = 'logout_action.php'</script>";
}
?>
