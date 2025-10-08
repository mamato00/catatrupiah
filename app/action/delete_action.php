<?php
include '../../includes/db_config.php';

$id = $_GET['id'];
$sql = "DELETE FROM transactions WHERE id = '$id'";
if($pdo->query($sql) == TRUE)
    header("Location: ../main.php");
else {
    echo "<script>alert('Something went wrong...');
    window.location = '../main.php'</script>";
}