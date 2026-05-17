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
    <title>Login</title>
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

        <h1>Login</h1>

        <?php
        
            // Form submittion

            if (isset($_POST["submit"])) {

                // Get inputs

                $email = $_POST["email"];
                $pass = $_POST["pass"];

                // Check that the email is registered in the database

                $result = $conn -> query("SELECT * FROM accounts WHERE Email = '$email'");

                // If the account exists
                if ($result -> num_rows > 0) {

                    // Check that the inputted password matches the account's password

                    // Get the account data
                    $accountData = $result -> fetch_assoc();

                    // If the two passwords match
                    if (password_verify($pass, $accountData["Password"])) {

                        // Log the user in
                        $_SESSION["AccountID"] = $accountData["AccountID"];

                        // Redirect the user
                        header("Location: dashboard.php");

                    } else { // Passwords do not match
                        echo "<p class='error'>Invalid login details.</p>";
                    }

                } else { // Account does not exist
                    echo "<p class='error'>Invalid login details.</p>";
                }

            }

            // Output message if the user is already logged in

            if (check_login()) {
                // Get user email address and output it
                $userData = $conn -> query("SELECT * FROM accounts WHERE AccountID = '{$_SESSION['AccountID']}'") -> fetch_assoc();
                echo "<p style='text-align:center;'>You are currently logged in as: {$userData['Email']}";
            }
        
        ?>

        <!-- Form to login the user -->
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">

            <label for="email">Email</label> <br><br>
            <input type="email" name="email" id="email" placeholder="Enter email address" maxlength="255" required> <br><br>
            <label for="pass">Password</label> <br><br>
            <input type="password" name="pass" id="pass" placeholder="Enter password" minlength="8" maxlength="50" required>
            <!-- Toggle password visibility button -->
            <input type="button" onclick="togglePass()" id="toggle" value="Show Password"> <br><br><br>
            <div class="button-container">
                <input type="submit" name="submit" value="Login">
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