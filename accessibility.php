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
    <title>Accessibility</title>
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

        <h1>Accessibility</h1>

        <!-- Form to gather the user's accessibility preferences -->
        <form method="dialog">

            <label for="font">Font Size</label> <br><br>
            <select name="font" id="font">
                <option>Default</option>
                <option>Large</option>
                <option>Extra Large</option>
            </select> <br><br>

            <label for="theme">Page Theme</label> <br><br>
            <select name="theme" id="theme">
                <option>Light</option>
                <option>Dark</option>
            </select> <br><br>

            
            <div class="button-container">
                <input type="submit" name="submit" onclick="savePrefs()" value="Update Preferences">
            </div>

        </form>

        <!-- Disclaimer and button to delete accessibility cookies -->
        <div class="disclaimer">
            <p>We use local storage to save your accessibility preferences locally to your machine.</p>
            <p>To delete your accessibility settings from local storage, please click the button below.</p>
            <div class="button-container">
                <button onclick="deletePrefs()">Delete Preferences</button>
            </div>
        </div>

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

    // Function to save accessibility preferences in local storage

    function savePrefs() {

        // Get accessibility preferences from form

        fontSize = document.getElementById("font").value;
        pageTheme = document.getElementById("theme").value;

        // Save preferences in local storage

        localStorage.setItem("fontSize", fontSize);
        localStorage.setItem("pageTheme", pageTheme);

        // Reload page to avoid changes not going back to default
        window.location.href = "accessibility.php";

    }

    // Function to delete accessibility preferences from local storage

    function deletePrefs() {

        // Remove items from local storage
        localStorage.removeItem("fontSize");
        localStorage.removeItem("pageTheme");

        // Reload the page to clear applied changes
        window.location.href = "accessibility.php";

    }

</script>

</html>