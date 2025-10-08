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
    $stmt = $pdo->prepare("UPDATE transactions SET amount = ?, transaction_date = ?, category_id = ?, description = ? WHERE id = ?");

    // Execute the statement with an array of parameters
    if ($stmt->execute([$nilai, $tanggal, $kategori, $deskripsi, $_GET['id'],])) {
        echo "<script>alert('Record edited successfully');</script>";
    } else {
        echo "<script>alert('Something went wrong');</script>";
    }
    header("Location:../main.php");
} else {
    echo "Invalid request method.";
}

