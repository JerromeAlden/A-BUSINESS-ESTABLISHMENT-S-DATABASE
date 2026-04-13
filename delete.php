<?php
// Include database connection
include 'dbconfig.php';

/*
   Demonstration of deleting a record from the Customers table.
   This will remove the customer with a specific ID (example: customer_id = 3).
*/

// SQL statement with placeholder
$sql = "DELETE FROM Customers WHERE customer_id = ?";

// Prepare the statement
$stmt = $pdo->prepare($sql);

// Execute with actual value (deletes the customer with ID 3)
$stmt->execute([3]);

// Show confirmation message
echo "<h2>Item 8: Deletion Successful</h2>";
echo "Customer with ID 3 has been deleted from the database.<br><br>";

// Fetch all current members to show updated list
$stmt = $pdo->query("SELECT * FROM Customers");

// Display results using print_r inside <pre> tags
echo "<b>Current Members in Database:</b><br>";
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";
?>
