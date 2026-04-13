<?php
// Include database connection
include 'dbconfig.php';

/*
   Demonstration of joining 3+ tables:
   - Orders
   - Customers
   - OrderDetails
   - MenuItems
   This query shows which customer ordered which menu item and in what quantity.
*/

$sql = "SELECT 
            Orders.order_id, 
            Customers.name AS customer, 
            MenuItems.name AS item, 
            OrderDetails.quantity
        FROM Orders
        JOIN Customers ON Orders.customer_id = Customers.customer_id
        JOIN OrderDetails ON Orders.order_id = OrderDetails.order_id
        JOIN MenuItems ON OrderDetails.item_id = MenuItems.item_id";

$stmt = $pdo->query($sql);

// Display results using print_r inside <pre> tags
echo "<pre>";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "</pre>";
?>
