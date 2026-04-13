<?php
// Database connection using PDO
$host = "localhost";
$dbname = "restaurant_db"; // your database name
$username = "root";        // default in XAMPP
$password = "";            // default is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Connection successful
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
