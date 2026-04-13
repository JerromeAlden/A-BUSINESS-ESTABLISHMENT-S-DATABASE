<?php
// Include database connection
include 'dbconfig.php';

/*
   Demonstration of rendering SQL query results in an HTML table.
   This will fetch all records from the Customers table and display them
   in a structured HTML table with borders.
*/

// Run a query to get all customers
$stmt = $pdo->query("SELECT * FROM Customers");

// Start HTML table
echo "<h2>Item 10: Render Records in HTML Table</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th></tr>";

// Loop through each row and display in table cells
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>";
    echo "<td>".$row['customer_id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['phone']."</td>";
    echo "</tr>";
}

// Close table
echo "</table>";
?>
