<?php
// Centralized database connection for local development and Vercel environment variables
$con = mysqli_connect(
    getenv('DB_HOST') ?: "localhost",
    getenv('DB_USER') ?: "root",
    getenv('DB_PASSWORD') ?: "",
    getenv('DB_NAME') ?: "myhmsdb"
);

if (mysqli_connect_errno()) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
