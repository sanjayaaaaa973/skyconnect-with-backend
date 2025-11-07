<?php
// Database configuration for InfinityFree
$host = "sql100.infinityfree.com";
$username = "if0_40267755";
$password = "VjMYW8k3xApXPXA";
$database = "if0_40267755_login";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");
?>