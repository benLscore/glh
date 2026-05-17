<?php
// Initial PHP
include 'dbcon.php';
include 'checklogin.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <!-- Stylesheet links -->
    <link rel="stylesheet" href="css/structure.css">
    <link rel="stylesheet" href="css/shop.css">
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

        <form method="post" action="<?= $_SERVER["PHP_SELF"] ?>">

        <h1>Shop</h1>

        <!-- Write order to the database -->
        <?php

            // Form Submittion

            if (isset($_POST["submit"])) {

                // Get list of product IDs

                $products = $conn -> query("SELECT * FROM products");
                $productIDs = [];
                while ($product = $products -> fetch_assoc()) {
                    array_push($productIDs, $product["ProductID"]);
                }

                // Get total price of the order

                $totalPrice = 0;
                foreach($productIDs as $productID) {
                    
                    // If the product is on sale and the product has been bought
                    if (isset($_POST["productQuantity-$productID"]) && $_POST["productQuantity-$productID"] > 0) {

                        // Add the price multiplied by the quantity (converted into decimal numbers) to the total price
                        $totalPrice += floatval($_POST["productPrice-$productID"]) * floatval($_POST["productQuantity-$productID"]);

                    }
                }

                // Take away loyalty points if the order was discounted
                
                if (isset($_POST["discount"])) {
                    $discounted = 1; // Order was discounted

                    // Get user data and take away 50 loyalty points
                    $userData = $conn -> query("SELECT * FROM accounts WHERE AccountID = '{$_SESSION['AccountID']}'") -> fetch_assoc();
                    $newLoyaltyPoints = $userData["LoyaltyPoints"] - 50;

                    // Update loyalty points value in the database
                    $conn -> query("UPDATE accounts SET LoyaltyPoints = '$newLoyaltyPoints' WHERE AccountID = '{$_SESSION['AccountID']}'");
                } else {
                    $discounted = 0; // Order was not discounted
                }

                // Get additional information about the order

                $accountID = $_SESSION["AccountID"];
                $date = $_POST["date"];
                $type = $_POST["type"];

                // If the order type is for delivery, collect location data
                if ($type === "Delivery") {
                    $postcode = $_POST["postcode"]; // haha. POSTcode. hah.a.
                    $address = $_POST["address"];
                } else { // If the order is not being delivered, leave location data blank
                    $postcode = "";
                    $address = "";
                }

                // Write order to the database

                $conn -> query("INSERT INTO orders
                (AccountID, Date, OrderType, Postcode, AddressLine1, Discounted, Status)
                VALUES ('$accountID', '$date', '$type', '$postcode', '$address', '$discounted', 'In Progress')");

                // Write each order item to the database

                // Get the order ID
                $orderID = $conn -> insert_id;

                foreach($productIDs as $productID) {

                    // If the product is on sale and the product has been bought
                    if (isset($_POST["productQuantity-$productID"]) && $_POST["productQuantity-$productID"] > 0) {

                        // Collect product details
                        $nameWhenBought = $_POST["productName-$productID"];
                        $priceWhenBought = $_POST["productPrice-$productID"];
                        $quantity = $_POST["productQuantity-$productID"];
                        $producerName = $_POST["productProducer-$productID"];

                        // Write details to the database

                        $conn -> query("INSERT INTO order_items
                        (OrderID, ProductID, NameWhenBought, PriceWhenBought, Quantity, ProducerName, Status)
                        VALUES ('$orderID', '$productID', '$nameWhenBought', '$priceWhenBought', '$quantity', '$producerName', 'In Progress')");

                        // Decrement stock level

                        // Get product details
                        $productData = $conn -> query("SELECT * FROM products WHERE ProductID = '$productID'") -> fetch_assoc();

                        // Calculate new stock level
                        $newStockLevel = $productData["StockLevel"] - $quantity;

                        // Update product stock level
                        $conn -> query("UPDATE products SET StockLevel = '$newStockLevel' WHERE ProductID = '$productID'");

                    }
                    
                }

                echo "<p class='success'>Order successfully placed!</p>";

            }
            
            
        ?>

        <section class="products-section">

            <!-- Display Products -->
            <?php

                // Output all products and their details

                // Get all of the products
                $products = $conn -> query("SELECT * FROM products");

                // If a product exists
                if ($products -> num_rows > 0) {

                    // Display search box

                    echo "<p style='text-align:center;'><input type='text' id='query' placeholder='Enter search query'></p>";

                    // Echo beginning of "products" div
                    echo "<div class='products'>";

                    $productIDs = []; // Record each product ID

                    // Iterate through each product

                    while ($product = $products -> fetch_assoc()) :

                        $productID = $product["ProductID"];

                        array_push($productIDs, $productID);

                        ?>

                        <div class="product">

                            <!-- Hidden Data -->
                            <!-- Uses IDs and names including the product ID to store product details -->
                            <input type="hidden" value="<?= $product["Name"] ?>" name="productName-<?= $productID ?>" id="productName-<?= $productID ?>">
                            <input type="hidden" value="<?= $product["ProducerName"] ?>" name="productProducer-<?= $productID ?>" id="productProducer-<?= $productID ?>">
                            <input type="hidden" value="<?= $product["Price"] ?>" name="productPrice-<?= $productID ?>" id="productPrice-<?= $productID ?>">

                            <!-- Product Details -->
                            <h2><?= $product["Name"] ?></h2>
                            <p>Sold by: <?= $product["ProducerName"] ?></p>
                            <p>Price: £<?= $product["Price"] ?></p>

                            <?php
                            
                            if ($product["StockLevel"] > 0) : // If the product is in stock
                            ?>
                                <p>In stock: <?= $product["StockLevel"] ?></p>
                                <p>Quantity <input type="number" placeholder="Enter quantity" name="productQuantity-<?= $productID ?>" id="productQuantity-<?= $productID ?>" max="<?= $product["StockLevel"] ?>"></p>
                            <?php
                            else :
                            ?>
                                <p><strong>Product unavailable</strong></p>
                            <?php
                            endif;
                            ?>

                        </div>

                        <?php

                    endwhile;

                    $productIDJSON = json_encode($productIDs); // Create JSON of products IDs to pass to JavaScript

                    // Close products div
                    echo "</div>";


                } else { // If no products exist
                    echo "<p style='text-align:center;'>No products found.</p>";
                    $productIDJSON = "''"; // Set the product JSON to empty to avoid errors
                }

            ?>
        
        </section>

        <section class="orderform-section">

            <!-- Collect additional data about the order -->
            <?php
            
            if (!check_login()) { // If the user is not logged in
                echo "<p style='text-align:center;'><a href='login.php'>Login</a> to place an order.</p>";
            } else {

                $userData = $conn -> query("SELECT * FROM accounts WHERE AccountID = {$_SESSION['AccountID']}") -> fetch_assoc();

                // If products exist in the database and the user is not a producer, output the order form
                if ($products -> num_rows > 0 && $userData["AccountType"] != "Producer") :
                ?>

                    <h2>Order</h2>
                        <div class="order-form">

                            <label for="date">Date</label> <br><br>
                            <input type="date" name="date" id="date" required> <br><br>
                            <label for="type">Order Type</label> <br><br>
                            <select name="type" id="type" required>
                                <option>Collection</option>
                                <option>Delivery</option>
                            </select> <br><br>

                            <!-- Location data if the type is for delivery -->
                            <div id="location-data" style="display:none;">
                                <label for="postcode">Postcode</label> <br><br>
                                <input type="text" name="postcode" id="postcode" placeholder="Enter postcode" maxlength="8"> <br><br>
                                <label for="address">Address Line 1</label> <br><br>
                                <input type="text" name="address" id="address" placeholder="Enter address line 1" maxlength="100"> <br><br>
                            </div>

                            <?php
                            // Output a discount box if the user has enough loyalty points
                            if ($userData["LoyaltyPoints"] > 49) {
                                echo "
                                <label for='discount'>Apply 20% Discount (50 loyalty points)</label>
                                <input type='checkbox' id='discount' name='discount'>
                                ";
                            }
                            ?>
                            
                        </div>

                <?php
                endif;

            }

            ?>
        
        </section>
        

        
        <section id="summary"></section>

        </form>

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

<!-- Script to show/hide location inputs -->
<script>

    type = document.getElementById("type");

    if (type) { // If the type dropdown exists

        // Get elements from the page

        locationData = document.getElementById("location-data");
        postcode = document.getElementById("postcode");
        address = document.getElementById("address");

        function locationVisibility() {
            
            if (type.value === "Collection") { // Order being collected; do not get location data
                locationData.style.display = "none";
                postcode.required = "";
                address.required = "";
            } else if (type.value === "Delivery") { // Order being delivered; get location data
                locationData.style.display = "block";
                postcode.required = "true";
                address.required = "true";
            }

        }

        // Run the function every time the dropdown value changes
        type.addEventListener("input", locationVisibility);
        

        // Set date input to not allow inputs before the current date

        // Get current date
        today = new Date().toISOString().split("T")[0];

        // Set the earliest date possible to the current date
        document.getElementById("date").setAttribute("min", today);

    }

</script>



<!-- Script to update the order summary -->
<script>

    if (document.querySelector(".products") && document.querySelector(".order-form")) { // If a product exists and the user is logged in as a customer

        productIDs = <?= $productIDJSON ?>; // Get list of product IDs from PHP
        summarySection = document.getElementById("summary"); // Summary section to write to

        function updateSummary() {

            // Reset summary section
            summarySection.innerHTML = "";

            // Define beginning HTML structure for the summary section
            summaryHTML = "<h2>Summary</h2> <table>";

            totalPrice = 0;

            productIDs.forEach(productID => {

                // Check if the product is for sale and the user has entered a quantity

                quantity = document.getElementById("productQuantity-" + productID);
                if (quantity && quantity.value > 0) {

                    // Get the name, price and quantity of the product
                    productName = document.getElementById("productName-" + productID).value;
                    productPrice = document.getElementById("productPrice-" + productID).value;
                    productQuantity = quantity.value;

                    // Calculate price of the order item, add to total price and set it to a fixed amount
                    itemPrice = productPrice * productQuantity;
                    totalPrice += itemPrice;
                    itemPrice = itemPrice.toFixed(2);

                    // Output the values to the summary

                    summaryHTML += "<tr> <td>" + productName + " x " + productQuantity + "</td>";
                    summaryHTML += "<td class='price'>£" + itemPrice + "</td></tr>";
                }

            });

            // If nothing is being bought, clear the summary

            if (totalPrice == 0) {
                summaryHTML = "";
            } else {

                // Add delivery fee if the order is for delivery
                if (type.value === "Delivery") {
                    summaryHTML += "<tr> <td>Delivery Fee</td> <td class='price'>£5.00</td> </tr>";
                    totalPrice += 5;
                }

                // Calculate discount if the user is eligible and it has been applied

                discount = document.getElementById("discount");
                if (discount && discount.checked) { // Discount is available, and the box has been checked
                    discountAmount = totalPrice * 0.2; // Calculate 20% of the total
                    discountAmount = discountAmount.toFixed(2);
                    summaryHTML += "<tr> <td>20% Discount</td> <td class='price'>- £" + discountAmount + "</td></tr>";
                    totalPrice -= discountAmount;
                }
                

                // Output total cost and submit button
                summaryHTML += "</table>";
                summaryHTML += "<div class='total'><p>Total Cost: <strong>£" + totalPrice.toFixed(2) + "</strong></p>";
                summaryHTML += "<input type='submit' name='submit' value='Place Order'>";

                // Write HTML to the summary
                summarySection.innerHTML = summaryHTML;
            
            }        

        }

        // Update summary when a quantity is changed

        // Iterate through each quantity input
        productIDs.forEach(productID => {

            quantity = document.getElementById("productQuantity-" + productID);
            // If the quantity exists, add event listener to listen for an input
            if (quantity) {
                quantity.addEventListener("input", updateSummary);
            }

        });

        // Update summary when the order type is changed
        type.addEventListener("input", updateSummary);

        // If the user is eligible for a discount, update summary when the checkbox is clicked
        checkbox = document.getElementById("discount");
        if (checkbox) {
            checkbox.addEventListener("input", updateSummary);
        }
    }

</script>

<!-- Script to search for a desired product -->
<script>

    if (document.querySelector(".products")) { // If a product exists

        function search() {

            query = document.getElementById("query").value.toLowerCase();
            products = document.querySelectorAll(".product");

            products.forEach(product => {

                if (product.innerText.toLowerCase().includes(query)) {
                    product.style.display = "flex";
                } else {
                    product.style.display = "none";
                }

            });

        }

        queryBox = document.getElementById("query");
        queryBox.addEventListener("input", search);

    }

</script>

<!-- Apply accessibility preferences -->

<script src="js/accessibility.js"></script>
<script>
    applyPrefs();
</script>

</html>