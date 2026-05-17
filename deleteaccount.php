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
    <title>Delete Account</title>
    <!-- Stylesheet links -->
    <link rel="stylesheet" href="css/structure.css">
    <link rel="stylesheet" href="css/form.css">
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

        <h1>Delete Account</h1>

        <?php
        
            // Form submittion

            if (isset($_POST["submit"])) {

                // Get account ID
                $accountID = $_SESSION["AccountID"];

                // Delete user's order items

                // Get all orders made by the user
                $userOrders = $conn -> query("SELECT * FROM orders WHERE AccountID = '{$_SESSION['AccountID']}'");
                
                while ($order = $userOrders -> fetch_assoc()) { // For each order made by the user

                    // For each order item in the order

                    $orderItems = $conn -> query("SELECT * FROM order_items WHERE OrderID = '{$order['OrderID']}'");
                    while ($item = $orderItems -> fetch_assoc()) {

                        // Add quantity back to stock level if the item was still in progress
                        if ($item["Status"] === "In Progress") {

                            $productID = $item["ProductID"];
                            $productData = $conn -> query("SELECT * FROM products WHERE ProductID = '$productID'") -> fetch_assoc(); // Get data of product
                            $newStockLevel = intval($productData["StockLevel"]) + intval($item["Quantity"]); // Add quantity of order item to stock level
                            $conn -> query("UPDATE products SET StockLevel = '$newStockLevel' WHERE ProductID = '$productID'"); // Update stock level
                            
                        }                        
                        
                    }

                    // Delete all order items belonging to the order
                    $conn -> query("DELETE FROM order_items WHERE OrderID = '{$order['OrderID']}'"); 

                }

                // Delete all orders made by the user
                $conn -> query("DELETE FROM orders WHERE AccountID = '$accountID'");

                // Delete user's account
                $conn -> query("DELETE FROM accounts WHERE AccountID = '$accountID'");
                
                // Logout user
                header("Location: logout.php");
                
            }
        
        ?>

        <?php
        
        // Get user data

        $userData = $conn -> query("SELECT * FROM accounts WHERE AccountID = '{$_SESSION['AccountID']}'") -> fetch_assoc();

        // Do not display the delete account form if the user is not a customer

        if ($userData["AccountType"] != "Customer") :
            echo "<p class='error'>Only customers can delete their account.</p>";
        else : // Display the form
            ?>

                <!-- Form to delete the user's account and data -->
                <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">

                    <p style="text-align:center;">Are you sure that you want to delete your account and all of your data, including order history?
                        This action is permanent and cannot be undone.</p>
                    <div class="button-container">
                        <input type="submit" name="submit" value="Delete Account">
                    </div>

                </form>

            <?php
        endif;
        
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

<script src="js/togglepass.js"></script>

</html>