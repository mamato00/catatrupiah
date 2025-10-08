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

if (isset($_GET['id'])) {
    $articleId = $_GET['id'];

    try {
        // Get the photo path of the article to delete
        $query = "SELECT photo FROM articles WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$articleId]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC);

        // Delete the article from the database
        $query = "DELETE FROM articles WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$articleId]);

        // Delete the photo file if it exists
        if ($article && $article['photo']) {
            $photoPath = '../../' . $article['photo'];
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
        }

        header("Location: ../admin/adminPage.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>
