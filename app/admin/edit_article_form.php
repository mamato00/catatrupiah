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
        // Fetch article data
        $query = "SELECT * FROM articles WHERE id = ?";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$articleId]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Artikel</title>
    <link rel="stylesheet" href="adminStyles.css">
    <link rel="icon" href="../../images/favicon.ico">
</head>
<body>
        <form id="edit-article-form" method="POST" action="../action/edit_article_action.php?id=<?php echo $_GET['id'] ?>" enctype="multipart/form-data">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required value="<?php echo $article['title'] ?>">
            
            <label for="content">Content:</label>
            <textarea id="content" name="content" required><?php echo $article['content'] ?></textarea>
            
            <label for="author">Author:</label>
            <input type="text" id="author" name="author" required value="<?php echo $article['author'] ?>">
            
            <label for="photo">Photo:</label>
            <input type="file" id="photo" name="photo">
            
            <button type="submit">Edit Article</button>
        </form>
</body>
</html>