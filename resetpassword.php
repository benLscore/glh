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
    <title>Reset Password</title>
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

        <h1>Reset Password</h1>

        <?php
        
            // Form submittion

            if (isset($_POST["submit"])) {

                // Get the inputted password and hash it

                $pass = $_POST["pass"];
                $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

                // Update password in database with the new password

                $conn -> query("UPDATE accounts SET Password = '$hashedPass' WHERE AccountID = '{$_SESSION['AccountID']}'");

                // Output confirmation message
                
                echo "<p class='success'>Password successfully changed!</p>";

            }
        
        ?>

        <!-- Form to set a new password for the user -->
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">

            <label for="pass">New Password</label> <br><br>
            <input type="password" name="pass" id="pass" placeholder="Enter password" minlength="8" maxlength="50" required>
            <!-- Toggle password visibility button -->
            <input type="button" onclick="togglePass()" id="toggle" value="Show Password"> <br><br><br>
            <div class="button-container">
                <input type="submit" name="submit" value="Update Password">
            </div>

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

<!-- Apply accessibility preferences -->

<script src="js/accessibility.js"></script>
<script>
    applyPrefs();
</script>

<script src="js/togglepass.js"></script>

</html>