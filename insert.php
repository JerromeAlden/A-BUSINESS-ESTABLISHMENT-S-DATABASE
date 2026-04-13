<?php
// Include database connection
include 'dbconfig.php';

/*
   Demonstration of inserting a record into the Customers table.
   This will add a new customer named Logan Paul with his email and phone number.
*/

// SQL statement with placeholders
$sql = "INSERT INTO Customers (name, email, phone) VALUES (?, ?, ?)";

// Prepare the statement
$stmt = $pdo->prepare($sql);

// Execute with actual values
$stmt->execute(["Logan Paul", "logan@email.com", "09171234567"]);

// Show confirmation message
echo "<h2>Item 7: Insertion Successful</h2>";
echo "Member <b>Logan Paul</b> has been added to the database!<br><br>";

// Fetch all current members to show updated list
$stmt = $pdo->query("SELECT * FROM Customers");

// Display results using print_r inside <pre> tags
echo "<b>Current Members in Database:</b><br>";
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";
?>
