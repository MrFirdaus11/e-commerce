<?php
session_start();
require_once 'config/koneksi.php';

if (isset($_POST['message'])) {
    $message = htmlspecialchars($_POST['message']);
    $username = $_SESSION['username']; // Ambil username dari session

    $query = "INSERT INTO chat (username, message, created_at) VALUES ('$username', '$message', NOW())";
    mysqli_query($koneksi, $query);
}
?> 