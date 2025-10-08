<?php
session_start();
include '../../includes/db_config.php';
include '../../includes/check_login.php';

if (isset($_GET['id'])) {
    $userId = $_GET['id'];
    try {
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: ../admin/adminPage.php');
        } else {
            echo "Error deleting record.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "No user ID specified.";
}
?>