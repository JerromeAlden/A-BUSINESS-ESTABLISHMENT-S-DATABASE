<?php
// Include database connection
include 'dbconfig.php';

/*
   Demonstration of updating a record in the Customers table.
   This will update the phone number of the customer with a specific ID (example: customer_id = 2).
*/

// SQL statement with placeholders
$sql = "UPDATE Customers SET phone = ? WHERE customer_id = ?";

// Prepare the statement
$stmt = $pdo->prepare($sql);

// Execute with actual values (updates Maria Santos' phone number)
$stmt->execute(["09991234567", 2]);

// Show confirmation message
echo "<h2>Item 9: Update Successful</h2>";
echo "Customer with ID 2 has had their phone number updated.<br><br>";

// Fetch all current members to show updated list
$stmt = $pdo->query("SELECT * FROM Customers");

// Display results using print_r inside <pre> tags
echo "<b>Current Members in Database:</b><br>";
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";
?>
