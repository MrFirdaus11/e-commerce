<?php
session_start();
require_once 'config/koneksi.php';

$query = "SELECT * FROM chat ORDER BY created_at ASC";
$result = mysqli_query($koneksi, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div><strong>{$row['username']}:</strong> {$row['message']}</div>";
}
?> 