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
    <title>Registration</title>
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

        <h1>Register</h1>

        <?php
        
            // Form submittion

            if (isset($_POST["submit"])) {

                // Get inputs

                $fname = $_POST["fname"];
                $lname = $_POST["lname"];
                $email = $_POST["email"];
                $pass = $_POST["pass"];

                // Ensure that email does not already exist in the database

                // Check the database for an account with the inputted email
                $result = $conn -> query("SELECT * FROM accounts WHERE Email = '$email'");

                // Output an error message if an account is found
                if ($result -> num_rows > 0) {
                    echo "<p class='error'>This email cannot be used. Please enter another email.</p>";
                } else { // No accounts are found
                    
                    // Hash the password

                    $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

                    // Generate a random account ID

                    $accountID = "";
                    for ($i = 0; $i < 20; $i++) {
                        $accountID .= random_int(0,9); // Append random integer to the ID 20 times
                    }

                    // Create account in the database

                    $conn -> query("INSERT INTO accounts
                    (AccountID, FirstName, LastName, Email, Password, LoyaltyPoints, AccountType)
                    VALUES ('$accountID', '$fname', '$lname', '$email', '$hashedPass', '0', 'Customer')");

                    // Output confirmation message

                    echo "<p class='success'>Account successfully made!</p>";

                }

            }
        
        ?>

        <!-- Form to collect registration data -->
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">

            <label for="fname">First Name</label> <br><br>
            <input type="text" name="fname" id="fname" placeholder="Enter first name" minlength="2" maxlength="50" required> <br><br>
            <label for="lname">Last Name</label> <br><br>
            <input type="text" name="lname" id="lname" placeholder="Enter last name" minlength="2" maxlength="50" required> <br><br>
            <label for="email">Email</label> <br><br>
            <input type="email" name="email" id="email" placeholder="Enter email address" maxlength="255" required> <br><br>
            <label for="pass">Password</label> <br><br>
            <input type="password" name="pass" id="pass" placeholder="Enter password" minlength="8" maxlength="50" required>
            <!-- Toggle password visibility button -->
            <input type="button" onclick="togglePass()" id="toggle" value="Show Password"> <br><br><br>
            <div class="button-container">
                <input type="submit" name="submit" value="Create Account">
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