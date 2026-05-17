<?php
// Initial PHP
include 'dbcon.php';
include 'checklogin.php';
session_start();

// Send user to login page if they are not logged in
if (!check_login()) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Stylesheet links -->
    <link rel="stylesheet" href="css/structure.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>


    <header>

        <!-- Logo container with a link to the home page -->
        <div class="logo-container">
            <a href="index.php"><img src="image/logo.png" alt="Greenfield Local Hub logo"></a>
        </div>

        <!-- Navigational links -->
        <nav class="links-container">
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="ourproducers.php">Our Producers</a>
            <a href="buyinglocally.php">Why Buy Locally?</a>
        </nav>

        <!-- Account and accessibility management links -->
        <div class="management-container">

            <!-- Dropdown -->
            <div class="dropdown">
                <!-- Dropdown profile icon -->
                <img src="image/profile.png" alt="Profile icon" class="dropdown-img">
                <div class="dropdown-content">
                    <?php
                        // Display links based on whether the user is logged in
                        if (check_login()) {
                            echo "<a href='dashboard.php'>Dashboard</a>
                            <a href='logout.php'>Logout</a>";
                        } else {
                            echo "<a href='registration.php'>Register</a>
                            <a href='login.php'>Login</a>";
                        }
                    ?>
                </div>
            </div>

            <!-- Accessibility button -->
            <a href="accessibility.php"><img src="image/access.png" alt="Accessibility icon"></a>

        </div>

    </header>

    <main>

        <?php

            // Function to output user orders depending on their status
            function output_orders($conn, $accountID, $status) {

                // Get customer order that corresponds to the current status
                $orders = $conn -> query("SELECT * FROM orders WHERE AccountID = '$accountID' AND Status = '$status'");

                // Get every order if the user is an admin
                if ($accountID === "Admin") {
                    $orders = $conn -> query("SELECT * FROM orders WHERE Status = '$status'");
                }

                // If an order exists
                if ($orders -> num_rows > 0) {

                    echo "<h3>$status</h3>";

                    // For each order

                    while ($order = $orders -> fetch_assoc()) {

                        // Output a table and fill in the relevant data

                        echo "<table class='order'>";
                        echo "<tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Discount Applied</th>
                            </tr>";

                        echo "<tr>
                                <td>{$order['OrderID']}</td>
                                <td>{$order['Date']}</td>
                                <td>{$order['OrderType']}";

                        // Display location data if the order is for delivery
                        if ($order["OrderType"] === "Delivery") {
                            echo "<br>{$order['AddressLine1']}<br>{$order['Postcode']}";
                        }
                        echo "</td>";

                        // Display if the order was discounted or not
                        if ($order["Discounted"]) {
                            echo "<td>Yes</td>";
                        } else {
                            echo "<td>No</td>";
                        }

                        echo "</tr>";

                        // Output each order item and calculate the total price of the order

                        $orderID = $order["OrderID"];
                        $orderitems = $conn -> query("SELECT * FROM order_items WHERE OrderID = '$orderID'");
                        $totalPrice = 0.0;

                        echo "<tr><td colspan='4'>"; // Create a cell that takes up the entire row
                        
                        // For each order item
                        while ($item = $orderitems -> fetch_assoc()) {
                            
                            if ($item["Status"] === "Cancelled" && $order["Status"] != "Cancelled") { // If the item was cancelled, but the entire order has not been cancelled
                                $price = "CANCELLED";
                            } else {
                                // Calculate price
                                $price = number_format(floatval($item["PriceWhenBought"]) * floatval($item["Quantity"]), 2); // Format the price to 2 decimals
                                $totalPrice += $price;
                                $price = "£" . $price; // Include pound sign
                            }
                           
                            // Output item details
                            echo "{$item['NameWhenBought']} x {$item['Quantity']} = <strong>$price</strong> <br>";
                            
                        }

                        // Include a delivery fee if the order is for delivery
                        if ($order["OrderType"] === "Delivery") {
                            echo "Delivery Fee = <strong>£5.00</strong><br>";
                            $totalPrice += 5;
                        }

                        // If a discount has been applied
                        if ($order["Discounted"]) {
                            $discount = number_format($totalPrice * 0.2, 2);
                            $totalPrice -= $discount;
                            echo "Discount = <strong>- £$discount</strong><br>";
                        }
                        
                        // Output total price of the order

                        $totalPrice = number_format($totalPrice, 2);
                        echo "<br>Total Price: <strong>£$totalPrice</strong>";

                        echo "</td></tr>";
                        echo "</table>";

                        // Output a cancel button if the order is still in progress
                        if ($status === "In Progress") {
                            echo "<p style='margin-top:5px;'><a href='cancelorder.php?orderid=$orderID'>Cancel</a></p>";
                        }

                    }

                }

            }


            // Function to output order items and their details depending on their status
            function output_orderitems($conn, $producerName, $status) {

                $orderItems = $conn -> query("SELECT * FROM order_items WHERE ProducerName = '$producerName' AND Status = '$status'");

                // Get orders from all users if the user is an admin
                if ($producerName === "Admin") {
                    $orderItems = $conn -> query("SELECT * FROM order_items WHERE Status = '$status'");
                }

                // If an order item with the selected status exists
                if ($orderItems -> num_rows > 0) {

                    echo "<h3>$status</h3>";

                    echo "<table class='order'>
                            <tr>
                                <th>Product Name</th>
                                <th>Price When Bought</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Order Type</th>";
                    
                    // Include "Status" column if the order is in progress

                    if ($status === "In Progress") {
                        echo "<th>Status</th>";
                    }

                    echo "</tr>";
                    
                    while ($item = $orderItems -> fetch_assoc()) {

                        echo "<tr>
                            <td>{$item['NameWhenBought']}</td>
                            <td>£{$item['PriceWhenBought']}</td>
                            <td>{$item['Quantity']}</td>
                            ";
                        echo "<td>£" . number_format($item["PriceWhenBought"] * $item["Quantity"], 2) . "</td>";
                        
                        // Get information about the order type
                        $orderData = $conn -> query("SELECT * FROM orders WHERE OrderID = '{$item['OrderID']}'") -> fetch_assoc();

                        echo "<td>{$orderData['OrderType']}";

                        // Output location data if the order is for delivery
                        if ($orderData["OrderType"] === "Delivery") {
                            echo "<br><br><strong>{$orderData['AddressLine1']}
                                  <br>{$orderData['Postcode']}</strong>";
                        }
                        echo "</td>";

                        // Output complete/cancel options if the order item is in progress
                        if ($status === "In Progress") {
                            echo "<td> <a href='changeitem.php?id={$item['OrderItemID']}&status=Completed'>Complete</a> <br><br> 
                            <a href='changeitem.php?id={$item['OrderItemID']}&status=Cancelled'>Cancel</a>";
                        }

                        echo "</tr>";

                    }

                    echo "</table>";

                }
                

            }
        
            // Determine the account type of the user

            $accountID = $_SESSION["AccountID"];
            $userData = $conn -> query("SELECT * FROM accounts WHERE AccountID = '$accountID'") -> fetch_assoc();

            if ($userData["AccountType"] === "Customer") {

                // --- CUSTOMER DASHBOARD ---

                echo "<h1>Customer Dashboard</h1>";

                // Order History

                echo "<h2>Order History</h2>";

                // Get every customer order
                $orders = $conn -> query("SELECT * FROM orders WHERE AccountID = '$accountID'");

                // If orders are found
                if ($orders -> num_rows > 0) {

                    // Output user orders grouped by status

                    output_orders($conn, $accountID, "In Progress");
                    output_orders($conn, $accountID, "Completed");
                    output_orders($conn, $accountID, "Cancelled");

                } else { // The customer has not made any orders
                    echo "<p>No orders found. Go to the <a href='shop.php'>shop page</a> to place an order.</p>";
                }

                // Loyalty Scheme

                echo "<h2>Loyalty Scheme</h2>";
                echo "<div class='management'>";

                $loyaltyPoints = $userData["LoyaltyPoints"];
                echo "<p>Loyalty Points: $loyaltyPoints</p>";

                if ($loyaltyPoints < 50) {
                    // Display the amount of points needed for a discount
                    echo "<p>Amount of points needed for a discount: " . 50 - $loyaltyPoints . "</p>";
                } else {
                    // Inform the user they are eligible for a discount
                    echo "<p>You have enough points for a discount!</p>";
                    echo "<p>Claim 20% off your next order for 50 loyalty points</p>";
                }

                echo "</div>";


                // Account Management

                echo "<h2>Account Management</h2>";
                echo "<div class='management'>";

                echo "<p><a href='logout.php'>Logout</a></p>";
                echo "<p><a href='resetpassword.php'>Reset Password</a></p>";
                echo "<p><a style='color:red;' href='deleteaccount.php'>Delete Account</a></p>";

                echo "</div>";
                

            } else if ($userData["AccountType"] === "Producer") {

                // Store producer name
                $producerName = $userData["ProducerName"];

                // --- PRODUCER DASHBOARD ---

                echo "<h1>Producer Dashboard</h1>";

                // Order History

                echo "<h2>Order History</h2>";

                // Get all order items belonging to the producer
                $orderItems = $conn -> query("SELECT * FROM order_items WHERE ProducerName = '$producerName'");

                // If a product has been ordered
                if ($orderItems -> num_rows > 0) {
                    
                    output_orderitems($conn, $producerName, "In Progress");
                    output_orderitems($conn, $producerName, "Completed");
                    output_orderitems($conn, $producerName, "Cancelled");

                } else {
                    echo "<p>No orders found.</p>";
                }

                // Product Details

                echo "<h2>Product Details</h2>";

                // Get all of the products belonging to the producer

                $products = $conn -> query("SELECT * FROM products WHERE ProducerName = '$producerName'");

                echo "<table class='order' style='margin-bottom:50px;'>";

                echo "<tr>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock Level</th>
                        <th>Update Details</th>
                    </tr>";

                // Output each product's details as a row
                while ($product = $products -> fetch_assoc()) {                    
                    
                    echo "<tr>
                            <td>{$product["Name"]}</td>
                            <td>£{$product["Price"]}</td>
                            <td>{$product["StockLevel"]}</td>
                            <td> <a href='updateproduct.php?id={$product['ProductID']}'>Update</a> </td>
                        </tr>";

                }

                echo "</table>";

            } else if ($userData["AccountType"] === "Admin") {

                // --- ADMIN DASHBOARD ---

                echo "<h1>Admin Dashboard</h1>";

                echo "<h2>Main Overview</h2>";

                // Orders

                $orders = $conn -> query("SELECT * FROM orders");
                if ($orders -> num_rows > 0) :
                    ?>

                    <h3>Orders</h3>

                    <table class="admin-table">
                        <tr>
                            <td>Total number of orders</td>
                            <td><?= $orders -> num_rows ?></td>
                        </tr>
                        <tr>
                            <td>Number of orders in progress</td>
                            <td><?= $conn -> query("SELECT * FROM orders WHERE Status = 'In Progress'") -> num_rows ?></td>
                        </tr>
                        <tr>
                            <td>Number of orders completed</td>
                            <td><?= $conn -> query("SELECT * FROM orders WHERE Status = 'Completed'") -> num_rows ?></td>
                        </tr>
                        <tr>
                            <td>Number of orders cancelled</td>
                            <td><?= $conn -> query("SELECT * FROM orders WHERE Status = 'Cancelled'") -> num_rows ?></td>
                        </tr>
                        <tr>
                            <td>Number of orders discounted</td>
                            <td><?= $conn -> query("SELECT * FROM orders WHERE Discounted = 1") -> num_rows ?></td>
                        </tr>
                    </table>

                    <?php
                
                endif;

                $products = $conn -> query("SELECT * FROM products");
                if ($products -> num_rows > 0) :

                    ?>

                    <h3>Products</h3>

                    <table class="admin-table">
                        <tr>
                            <td>Number of products</td>
                            <td><?= $products -> num_rows ?></td>
                        </tr>
                        <tr>
                            <td>Number of products on sale</td>
                            <td><?= $conn -> query("SELECT * FROM products WHERE StockLevel > 0") -> num_rows ?></td>
                        </tr>

                        <tr>
                            <td>Total number of products sold</td>
                            <td><?php

                            
                            $soldItems = $conn -> query("SELECT * FROM order_items WHERE Status = 'Completed'");
                            $productsSold = 0;

                            // Total the amount of the product sold in each order item
                            while ($item = $soldItems -> fetch_assoc()) {
                                $productsSold += $item["Quantity"];
                            }

                            echo $productsSold;
                            
                            ?></td>
                        </tr>
                        
                    </table>

                    <h3>Earnings</h3>

                    <table class="admin-table">

                        <tr>
                            <td>Total amount of money made</td>
                            <td><?php

                                // Calculate total amount of money made

                                $soldItems = $conn -> query("SELECT * FROM order_items WHERE Status = 'Completed'");

                                $totalPrice = 0;
                                while ($item = $soldItems -> fetch_assoc()) {
                                    $totalPrice += number_format($item["PriceWhenBought"] * $item["Quantity"], 2);
                                }

                                echo "£" . number_format($totalPrice, 2);
                            
                            ?></td>
                        </tr>

                        <tr>
                            <td>Amount of money in progress</td>
                            <td><?php

                                // Calculate amount of money for items in progress

                                $soldItems = $conn -> query("SELECT * FROM order_items WHERE Status = 'In Progress'");

                                $totalPrice = 0;
                                while ($item = $soldItems -> fetch_assoc()) {
                                    $totalPrice += number_format($item["PriceWhenBought"] * $item["Quantity"], 2);
                                }

                                echo "£" . number_format($totalPrice, 2);
                            
                            ?></td>
                        </tr>

                        <tr>
                            <td>Amount of money cancelled</td>
                            <td><?php

                                // Calculate amount of money for items that have been cancelled

                                $soldItems = $conn -> query("SELECT * FROM order_items WHERE Status = 'Cancelled'");

                                $totalPrice = 0;
                                while ($item = $soldItems -> fetch_assoc()) {
                                    $totalPrice += number_format($item["PriceWhenBought"] * $item["Quantity"], 2);
                                }

                                echo "£" . number_format($totalPrice, 2);
                            
                            ?></td>
                        </tr>
                        
                    </table>

                    <?php

                endif;

                echo "<h2>Orders</h2>";

                output_orders($conn, "Admin", "In Progress");
                output_orders($conn, "Admin", "Completed");
                output_orders($conn, "Admin", "Cancelled");

                echo "<h2>Order Items</h2>";

                output_orderitems($conn, "Admin", "In Progress");
                output_orderitems($conn, "Admin", "Completed");
                output_orderitems($conn, "Admin", "Cancelled");

                // Create space between final table and footer
                echo "<br><br>";

            }
        
        ?>

    </main>

    <footer>

        <!-- Links to all main pages -->

        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="ourproducers.php">Our Producers</a></li>
            <li><a href="buyinglocally.php">Why Buy Locally?</a></li>
            <li><a href="privacypolicy.php">Privacy Policy</a></li>
        </ul>

        <ul>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="registration.php">Register</a></li>
            <li><a href="login.php">Log in</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
        </ul>

    </footer>
</body>

<!-- Apply accessibility preferences -->

<script src="js/accessibility.js"></script>
<script>
    applyPrefs();
</script>

</html>