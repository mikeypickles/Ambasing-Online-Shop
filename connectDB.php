<?php
$conn = mysqli_connect("localhost", "root", "", "shop_db");

if (!$conn) {
    die("Error: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
date_default_timezone_set('Asia/Bangkok');
?>