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
    <title>Why Buy Locally?</title>
    <!-- Stylesheet links -->
    <link rel="stylesheet" href="css/structure.css">
    <link rel="stylesheet" href="css/informational.css">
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

        <h1>Privacy Policy</h1>

        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam vulputate elit a tortor lacinia consequat.
            Sed volutpat lacus nec faucibus maximus. Nunc quis magna est. Nulla nunc velit, imperdiet ut erat non,
            tempus pulvinar tortor. In at bibendum lectus, et imperdiet tortor. Pellentesque ornare massa eget ex
            elementum mollis. Nunc ipsum nisi, aliquet vel porta nec, fermentum sit amet dolor. Nam nec odio quis leo
            cursus efficitur id in turpis. Donec nulla urna, dignissim sit amet magna nec, viverra fermentum elit. Nunc
            vel luctus lorem, et commodo ligula.</p>

        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam vulputate elit a tortor lacinia consequat.
            Sed volutpat lacus nec faucibus maximus. Nunc quis magna est. Nulla nunc velit, imperdiet ut erat non,
            tempus pulvinar tortor. In at bibendum lectus, et imperdiet tortor. Pellentesque ornare massa eget ex
            elementum mollis. Nunc ipsum nisi, aliquet vel porta nec, fermentum sit amet dolor. Nam nec odio quis leo
            cursus efficitur id in turpis. Donec nulla urna, dignissim sit amet magna nec, viverra fermentum elit. Nunc
            vel luctus lorem, et commodo ligula.</p>

        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam vulputate elit a tortor lacinia consequat.
            Sed volutpat lacus nec faucibus maximus. Nunc quis magna est. Nulla nunc velit, imperdiet ut erat non,
            tempus pulvinar tortor. In at bibendum lectus, et imperdiet tortor. Pellentesque ornare massa eget ex
            elementum mollis. Nunc ipsum nisi, aliquet vel porta nec, fermentum sit amet dolor. Nam nec odio quis leo
            cursus efficitur id in turpis. Donec nulla urna, dignissim sit amet magna nec, viverra fermentum elit. Nunc
            vel luctus lorem, et commodo ligula.</p>

        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam vulputate elit a tortor lacinia consequat.
            Sed volutpat lacus nec faucibus maximus. Nunc quis magna est. Nulla nunc velit, imperdiet ut erat non,
            tempus pulvinar tortor. In at bibendum lectus, et imperdiet tortor. Pellentesque ornare massa eget ex
            elementum mollis. Nunc ipsum nisi, aliquet vel porta nec, fermentum sit amet dolor. Nam nec odio quis leo
            cursus efficitur id in turpis. Donec nulla urna, dignissim sit amet magna nec, viverra fermentum elit. Nunc
            vel luctus lorem, et commodo ligula.</p>

        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam vulputate elit a tortor lacinia consequat.
            Sed volutpat lacus nec faucibus maximus. Nunc quis magna est. Nulla nunc velit, imperdiet ut erat non,
            tempus pulvinar tortor. In at bibendum lectus, et imperdiet tortor. Pellentesque ornare massa eget ex
            elementum mollis. Nunc ipsum nisi, aliquet vel porta nec, fermentum sit amet dolor. Nam nec odio quis leo
            cursus efficitur id in turpis. Donec nulla urna, dignissim sit amet magna nec, viverra fermentum elit. Nunc
            vel luctus lorem, et commodo ligula.</p>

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