<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Item</title>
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

// Check that an item ID was specified
if (!isset($_GET["id"])) {
    echo "<p class='error'>Error: An Order Item ID was not specified.</p>";
    exit();
}

// Check that a status was specified
if (!isset($_GET["status"])) {
    echo "<p class='error'>Error: A status was not specified.</p>";
    exit();
}

// Check that the status is Completed or Cancelled
if ($_GET["status"] != "Completed" && $_GET["status"] != "Cancelled") {
    echo "<p class='error'>Error: The specified status is invalid.</p>";
    exit();
}

// Get the producer name, item ID and status

$userData = $conn -> query("SELECT * FROM accounts WHERE AccountID = {$_SESSION['AccountID']}") -> fetch_assoc();
$producerName = $userData["ProducerName"];
$itemID = $_GET["id"];
$status = $_GET["status"];

// Search for selected item
$order = $conn -> query("SELECT * FROM order_items WHERE OrderItemID = '$itemID' AND ProducerName = '$producerName'");

// Check that the item exists and is being sold by the user
// Allow producers to edit items that belong to other producers

if ($userData["AccountType"] === "Admin") {
    $order = $conn -> query("SELECT * FROM order_items WHERE OrderItemID = '$itemID'");

    // Check if the order exists
    if ($order -> num_rows == 0) {
        echo "<p class='error'>Error: The specified item was not found.</p>";
        exit();
    }

} else if ($order -> num_rows == 0) {
    echo "<p class='error'>Error: The specified item was not found.</p>";
    exit();
}

// Get item data and order data
$itemData = $order -> fetch_assoc();
$orderData = $conn -> query("SELECT * FROM orders WHERE OrderID = '{$itemData['OrderID']}'") -> fetch_assoc();

// Check that the item status is still in progress
if ($itemData["Status"] != "In Progress") {
    echo "<p class='error'>Error: The item is no longer active.</p>";
    exit();
}


// Change item status
$conn -> query("UPDATE order_items SET Status = '$status' WHERE OrderItemID = '$itemID'");

// If the item was completed and the order was not discounted, add loyalty points

if ($status === "Completed" && !$orderData["Discounted"]) {

    // Calculate total price of the order item and format it to 2 dp
    $total = floatval($itemData["PriceWhenBought"]) * floatval($itemData["Quantity"]);
    $total = number_format($total, 2);

    // Calculate loyalty points as the total price x 5, rounded to an integer
    $loyaltyPoints = intval($total * 5);

    // Get data of the customer
    $customerData = $conn -> query("SELECT * FROM accounts WHERE AccountID = '{$orderData['AccountID']}'") -> fetch_assoc();

    // Add loyalty points to current loyalty points and update value in the database
    $newLoyaltyPoints = $loyaltyPoints += intval($customerData["LoyaltyPoints"]);
    $conn -> query("UPDATE accounts SET LoyaltyPoints = '$newLoyaltyPoints' WHERE AccountID = '{$customerData['AccountID']}'");

}

// Check if the entire order should be set to completed/cancelled

$result = $conn -> query("SELECT * FROM order_items WHERE OrderID = '{$orderData['OrderID']}' AND Status = 'In Progress'");

// If all of the items are completed / cancelled
if ($result -> num_rows == 0) {

    $result = $conn -> query("SELECT * FROM order_items WHERE OrderID = '{$orderData['OrderID']}' AND Status = 'Completed'");

    if ($result -> num_rows > 0) { // One item has been completed, so set the order status to Completed

        $conn -> query("UPDATE orders SET Status = 'Completed' WHERE OrderID = '{$orderData['OrderID']}'");
        
    } else { // All items have been cancelled, so set the order status to Cancelled

        $conn -> query("UPDATE orders SET Status = 'Cancelled' WHERE OrderID = '{$orderData['OrderID']}'");

    }

}

// Send user back to the dashboard
header("Location: dashboard.php");

?>

</body>
</html>