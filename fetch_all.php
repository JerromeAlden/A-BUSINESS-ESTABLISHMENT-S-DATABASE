<?php
// Include database connection
include 'dbconfig.php';

// Run a query to get all customers
$stmt = $pdo->query("SELECT * FROM Customers");

// Fetch all rows as associative array
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Display results using print_r inside <pre> tags
echo "<pre>";
print_r($rows);
echo "</pre>";
?>
