<?php
session_start();
include '../../includes/db_config.php';
include '../../includes/check_login.php';

// Atur waktu sesi
if (!isset($_SESSION['mulai'])) {
    $_SESSION['mulai'] = time();
} else {
    if (time() - $_SESSION['mulai'] > 1800) { // Waktu masa berlaku sesi 30 menit
        session_unset();
        session_destroy();
        header("Location: ../action/logout_action.php");
    }
}
$profilePicture = "pp-dark-blue.png";

// Ambil data pengguna dari database
try {
    $query = "SELECT * FROM users WHERE NOT id = ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$userId]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Ambil jumlah pengguna berdasarkan role
    $queryUserCount = "SELECT COUNT(*) as count FROM users WHERE role = 'user'";
    $stmtUserCount = $pdo->prepare($queryUserCount);
    $stmtUserCount->execute();
    $userCount = $stmtUserCount->fetch(PDO::FETCH_ASSOC)['count'];

    $queryAdminCount = "SELECT COUNT(*) as count FROM users WHERE role = 'admin'";
    $stmtAdminCount = $pdo->prepare($queryAdminCount);
    $stmtAdminCount->execute();
    $adminCount = $stmtAdminCount->fetch(PDO::FETCH_ASSOC)['count'];
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Rupiah</title>
    <link rel="stylesheet" href="adminStyles.css">
    <link rel="icon" href="../../images/favicon.ico">
</head>
<script src="https://kit.fontawesome.com/75b957f7e0.js" crossorigin="anonymous"></script>

<body>
    <aside>
        <!-- Side Menu -->
        <img id="profile-pict" src="<?php echo htmlspecialchars($profilePicture); ?>" alt="Profile Picture">
        <?php echo "<div id='profile-name'> <p>" . htmlspecialchars($username) . "</p> </div>"; ?>
        <div id="dashboard" class="selected">
            <i class="fa-solid fa-chart-line"></i>
            <p>Dashboard</p>
        </div>
        <div id="database-users">
            <i class="fa-solid fa-pencil" style="color: #ffffff;"></i>
            <p>Database Users</p>
        </div>
        <div id="articles-management">
        <i class="fa-regular fa-newspaper" style="color: #ffffff;"></i>
            <p>Articles</p>
        </div>
        <a href="../action/logout_action.php">
            <i class="fa-solid fa-right-from-bracket" style="color: #ffffff;"></i>
            <p>Log Out</p>
        </a>
    </aside>
    <main>
        <!-- Dashboard -->
        <div id="dashboard-content" class="content visible">
            <h2>Dashboard</h>
            <div class="dashboard-stats">
                <div class="stat">
                    <h5>Jumlah Users</h5>
                    <p><?php echo htmlspecialchars($userCount); ?> <i class="fa-solid fa-user" style="color: #ffffff;"></i></p>
                </div>
                <div class="stat">
                    <h5>Jumlah Admins</h5>
                    <p><?php echo htmlspecialchars($adminCount); ?> <i class="fa-solid fa-user-tie" style="color: #ffffff;"></i></p>
                </div>
            </div>
        </div>

        <!-- Input Data -->
        <div id="database-users-content" class="content hidden">
            <button id="add-admin-btn">Tambah Admin</button>
            <table id="users-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (count($users) > 0) {
                        foreach ($users as $user) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($user['username']) . "</td>";
                            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($user['role']) . "</td>";
                            echo "<td><button class='delete-user-btn' data-id='" . htmlspecialchars($user['id']) . "'>Delete</button></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div id="articles-management-content" class="content hidden">
            <h2>Articles Management</h2>
            <a href="add_article_form.php"><button>Tambah Artikel</button></a>
            <table id="articles-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Photo</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch articles from the database
            try {
                $query = "SELECT * FROM articles";
                $stmt = $pdo->query($query);
                $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (count($articles) > 0) {
                    foreach ($articles as $article) {
                        echo "<tr>";
                        echo '<td width="300px" style="word-break:break-all;">' . htmlspecialchars($article['title']) . "</td>";
                        echo "<td>" . htmlspecialchars($article['author']) . "</td>";
                        echo "<td>";
                        if ($article['photo']) {
                            echo "<img src='../../" . htmlspecialchars($article['photo']) . "' alt='Article Photo' width='100'>";
                        }
                        echo "</td>";
                        echo "<td>" . htmlspecialchars($article['created_at']) . "</td>";
                        echo '<td><a href="edit_article_form.php?id=' . htmlspecialchars($article['id']) .'"> <button>Edit</button></a>';
                        echo '<button class="delete-btn" data-id="' . htmlspecialchars($article['id']) .'">Delete</button></td>';
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No articles found</td></tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='6'>Error: " . $e->getMessage() . "</td></tr>";
            }
            ?>
        </tbody>
    </table>
        </div>
    </main>
    <script src="adminScript.js"></script>

</body>

</html>

