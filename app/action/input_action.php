<?php
session_start();
include '../../includes/db_config.php';

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ensure user_id is set in the session
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('User not logged in');</script>";
        header('../login/login.php');
    }

    $user_id = $_SESSION['user_id'];

    // Retrieve form data
    $kategori = ($_POST['kategori'] == 'Pemasukan') ? $_POST['kategori-pemasukan'] : $_POST['kategori-pengeluaran'];
    $nilai = $_POST['nilai'];
    $tanggal = date($_POST['tanggal']);
    $deskripsi = $_POST['deskripsi'];

    // Prepare the SQL statement with placeholders
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, amount, transaction_date, category_id, description) VALUES (?, ?, ?, ?, ?)");

    // Execute the statement with an array of parameters
    if ($stmt->execute([$user_id, $nilai, $tanggal, $kategori, $deskripsi])) {
        header("Location: ../main.php");
    } else {
        echo "<script>alert('Something went wrong');
        window.location = '../main.php';</script>";
    }
} else {
    echo "Invalid request method.";
}

