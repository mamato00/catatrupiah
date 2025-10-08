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
        <form id="add-article-form" method="POST" action="../action/add_article_action.php" enctype="multipart/form-data">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>
            
            <label for="content">Content:</label>
            <textarea id="content" name="content" required></textarea>
            
            <label for="author">Author:</label>
            <input type="text" id="author" name="author" required>
            
            <label for="photo">Photo:</label>
            <input type="file" id="photo" name="photo">
            
            <button type="submit">Add Article</button>
        </form>
</body>
</html>