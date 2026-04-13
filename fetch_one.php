<?php
// Include database connection
include 'dbconfig.php';

// Prepare a query to fetch one customer by ID
$stmt = $pdo->prepare("SELECT * FROM Customers WHERE customer_id = ?");

// Execute with a specific ID (example: 1 for Juan Dela Cruz)
$stmt->execute([1]);

// Fetch a single row
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// Display result using print_r inside <pre> tags
echo "<pre>";
print_r($row);
echo "</pre>";
?>
