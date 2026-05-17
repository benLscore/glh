<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Order</title>
    <link rel="stylesheet" href="css/structure.css">

    
</head>
<body>

<?php
// Initial PHP
include 'dbcon.php';
include 'checklogin.php';
session_start();


// Validation

// Send user to login page if they are not logged in
if (!check_login()) {
    header("Location: login.php");
}

// Check that an order ID has been specified

if (!isset($_GET["orderid"])) {
    echo "<p class='error'>Error: An Order ID was not specified.</p>";
    exit();
}

// Get account ID and order ID
$accountID = $_SESSION["AccountID"];
$orderID = $_GET["orderid"];

// Check that the order exists and belongs to the user
// Allow for admins to cancel orders belonging to other users

$userData = $conn -> query("SELECT * FROM accounts WHERE AccountID = '$accountID'") -> fetch_assoc();
$order = $conn -> query("SELECT * FROM orders WHERE OrderID = '$orderID' AND AccountID = '$accountID'");

if ($userData["AccountType"] === "Admin") {
    $order = $conn -> query("SELECT * FROM orders WHERE OrderID = '$orderID'");

    // Check if the order exists
    if ($order -> num_rows == 0) {
        echo "<p class='error'>Error: The order was not found.</p>";
        exit();
    }

} else if ($order -> num_rows == 0) { // Order doesn't exist or doesn't belong to the user
    echo "<p class='error'>Error: The order was not found.</p>";
    exit();
}

// Check that the order is currently in progress

$orderData = $order -> fetch_assoc();
if ($orderData["Status"] != "In Progress") {
    echo "<p class='error'>Error: The order is no longer active.</p>";
    exit();
}


// Cancel order items

// Get all of the order items
$orderItems = $conn -> query("SELECT * FROM order_items WHERE OrderID = '$orderID'");

// Iterate through each item
while ($item = $orderItems -> fetch_assoc()) {

    $itemID = $item["OrderItemID"];

    // Cancel the item if it has not been completed or cancelled
    $conn -> query("UPDATE order_items SET Status = 'Cancelled' WHERE OrderItemID = '$itemID' AND Status = 'In Progress'");

    // Update stock level of the product if the item is in progress
    if ($item["Status"] === "In Progress") {

        // Get product data
        $productData = $conn -> query("SELECT * FROM products WHERE ProductID = '{$item['ProductID']}'") -> fetch_assoc();

        // Add quantity of product bought to the stock level
        $newStockLevel = intval($productData["StockLevel"]) + intval($item["Quantity"]);

        // Update stock level with new value
        $conn -> query("UPDATE products SET StockLevel = '$newStockLevel' WHERE ProductID = '{$item['ProductID']}'");
        
    }

}


// Cancel / complete entire order

// Check if any of the order items have been completed
$result = $conn -> query("SELECT * FROM order_items WHERE OrderID = '$orderID' AND Status = 'Completed'");

if ($result -> num_rows > 0) {
    // If at least one item was completed, set the order to completed
    $conn -> query("UPDATE orders SET Status = 'Completed' WHERE OrderID = '$orderID'");
} else {
    // If all of the items have been cancelled, set the status to Cancelled
    $conn -> query("UPDATE orders SET Status = 'Cancelled' WHERE OrderID = '$orderID'");
}

// Send user back to the dashboard

header("Location: dashboard.php");

?>
    
</body>
</html>