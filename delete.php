<?php
session_start();
include 'config.php';

// Proteksi halaman
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM jurnal WHERE id=$id");
}

header("Location: index.php");
exit;
?>