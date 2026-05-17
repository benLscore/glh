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
    <title>Home</title>
    <!-- Stylesheet links -->
    <link rel="stylesheet" href="css/structure.css">
    <link rel="stylesheet" href="css/index.css">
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

        <!-- Top-most (hero) section -->
        <section class="hero-section">

            <div class="text-container">
                <h1>Greenfield Local Hub</h1>
                <p>Get fresh products straight from local farmers and food producers.</p>
            </div>

            <div class="image-container">
                <img src="image/wheat.jpg" alt="Wheat grass in a field in front of a sunset">
            </div>

        </section>

        <!-- "Who We Are" section - image is displayed on the left instead of on the right like the hero section -->
        <section class="whoweare-section">

            <div class="image-container">
                <img src="image/cows.jpg" alt="Three cows in a field looking at the camera">
            </div>

            <div class="text-container">
                <h2>Who We Are</h2>
                <p>We're a cooperative of local farmers and food producers with a focus on sustainability and getting
                    products straight to you. Learn more <a href="ourproducers.php">about our producers</a> or <a
                        href="buyinglocally.php">about why you should buy locally</a>.</p>
            </div>

        </section>

        <section class="ourproducts-section">

            <div class="text-container">
                <h2>Our Products</h2>
                <p>No need to visit our physical location. Simply visit our <a href="shop.php">online store</a> to
                    browse products, and <a href="registration.php">create
                        a free account</a> to place an order.</p>
            </div>

        </section>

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