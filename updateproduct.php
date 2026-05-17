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
    <title>Update Product</title>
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

        <h1>Update Product Details</h1>

        <?php
        
            // Form submittion

            if (isset($_POST["submit"])) {

                // Get product values and product ID

                $productID = $_GET["id"];
                $name = $_POST["name"];
                $price = $_POST["price"];
                $stock = $_POST["stock"];

                // Update values in the database

                $conn -> query("UPDATE products SET Name = '$name', Price = '$price', StockLevel = '$stock' WHERE ProductID = '$productID'");

                // Display confirmation message

                echo "<p class='success'>Product details have been updated!</p>";

            }
        
        ?>

        <?php

            // Check that the product ID has been specified
            if (isset($_GET["id"])) {

                // Check that the product specified belongs to the user
                $userData = $conn -> query("SELECT * FROM accounts WHERE AccountID = '{$_SESSION['AccountID']}'") -> fetch_assoc();

                $productID = $_GET["id"];
                $producerName = $userData["ProducerName"];

                $product = $conn -> query("SELECT * FROM products WHERE ProductID = '$productID' AND ProducerName = '$producerName'");

                if ($product -> num_rows > 0) :

                    $productData = $product -> fetch_assoc();

                    ?>

                    <!-- Form to update product details -->
                    <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"] . "?id=" . $_GET["id"]) ?>">

                        <label for="name">Product Name</label> <br><br>
                        <input type="text" name="name" id="name" placeholder="Enter product name" minlength="2" maxlength="50" value="<?= $productData['Name'] ?>" required> <br><br>
                        <label for="price">Price<br>£</label>
                        <input type="number" name="price" id="price" placeholder="Enter price" min="0.01" max="1000" step=".01" value="<?= $productData['Price'] ?>" required> <br><br>
                        <label for="stock">Stock Level</label> <br><br>
                        <input type="number" name="stock" id="stock" placeholder="Enter stock level" min="0" max="9999" value="<?= $productData['StockLevel'] ?>" required> <br><br>

                        <div class="button-container">
                            <input type="submit" name="submit" value="Update Details">
                        </div>

                    </form>

                    <?php

                else :
                    echo "<p class='error'>No product found.</p>";
                endif;

            } else {
                echo "<p class='error'>A product ID was not specified.</p>";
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

<script src="js/togglepass.js"></script>

</html>