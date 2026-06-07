<?php
$imagePath = "../image/1729519071_67165ddf56ba7.jpg";
echo "File exists: " . (file_exists($imagePath) ? "Yes" : "No") . "<br>";
echo "Is file: " . (is_file($imagePath) ? "Yes" : "No") . "<br>";
echo "<img src='$imagePath' alt='Test Image'>";