<?php 
    include 'includes/db_config.php';

    try {
        $sql = "SELECT * FROM articles WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        if($stmt->execute([$_GET['id']])) {
            $article = $stmt->fetch();
        } else {
            echo "<script>alert('Something went wrong');
            window.location = 'index.php';</script>";
        }
    } catch (PDOException $e) {
        echo $e->getMessage();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Rupiah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,400;0,600;1,200;1,400;1,600&display=swap" rel="stylesheet">
    <link rel="icon" href="images/favicon.ico">
</head>
<style>
    *{
        margin:0;
        padding:0;
        font-family: 'Poppins', sans-serif;
    }

    header {
        width: 100%;
        height: 4em;
        background-color: #3aed99;
        box-shadow: 0px 2px 4px rgb(128, 248, 202);
    }

    header img {
        width: 7em;
        padding:0.3em;
        margin-left:5%;
        margin-top:0.5em;
    }

    .home-button {
        display: flex;
        justify-content: center;
        padding-bottom: 40px;
    }

    .home-button a{
        text-decoration: none;
        color: #ffffff;
        background-color: #43ad7b;
        border-radius: 8px;
        transition: ease-out 0.2s;
        padding:12px 15px;
    }

    .home-button a:hover{
        transform: scale(1.02);
        background-color: #499c75;
    }

    .article-content {
        display:flex;
        flex-direction: column;
        margin: 20px auto;
        width: 80vw;
        text-align: justify;
        margin-bottom: 30px;
    }

    .article-content h1 {
        text-align: center;
        font-size: 1.5em;
    }

    .article-content h2 {
        margin:10px 0 10px 0;
        font-size: 1em;
    }

    .article-content p {
        font-size: 1em;
    }

    .article-content img {
        width: 35vw;
        margin:auto;
    }
</style>
<body>
    <header>
        <a href="index.php"><img src="images/LogoTeksPutih.png"></a>
    </header>
    <div class="article-content">
        <?php 
            echo "<h1>" . $article["title"] . "</h1>";
            echo "<img src='" . $article["photo"] . "'>";
            echo $article["content"];
        ?>
    </div>
    <div class="home-button">
        <a href="index.php">Home</a>
    </div>

</body>
</html>