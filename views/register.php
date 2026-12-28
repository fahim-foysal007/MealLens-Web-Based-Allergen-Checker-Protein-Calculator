<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account </title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <header>
        <div class="header-inner">
            <a class="logo" href="home.php">MealLens</a>
            <nav>
                <ul>
                    <li><a href="home.php">Home</a></li>
                    <?php if (isset($_SESSION["id"])) { ?>
                    <li><a href="logout.php">Sign Out</a></li>
                    <?php if (($_SESSION["role"] ?? "") == "admin") { ?><li><a href="admin.php">Admin</a></li><?php } ?>
                    <?php } else { ?>
                    <li><a href="login.php class="active"">Sign In</a></li>
                    <?php } ?>
                    <li><a href="profile.php">My Profile</a></li>
                    <li><a href="restaurants.php">Restaurants</a></li>
                    <li><a href="explore.php">Explore Food</a></li>
                    <li><a href="check.php">Check Food</a></li>
                    <li><a href="protein-calculator.php">Protein Calculator</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main">
        <h1>Create Account</h1>
        <p>Create an account to save your dietary profile.</p>
        <form id="registerForm" method="post">
            <fieldset>
                <legend>Account Details</legend>

                <label for="fullName">Full Name:</label>
                <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName ?? ""); ?>">
                <div class="error" id="nameError"><?php echo $nameError ?? ""; ?></div>

                <label for="contact">Email or Phone Number:</label>
                <input type="text" id="contact" name="contact" value="<?php echo htmlspecialchars($contact ?? ""); ?>">
                <div class="error" id="contactError"><?php echo $contactError ?? ""; ?></div>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password">
                <div class="error" id="passwordError"><?php echo $passwordError ?? ""; ?></div>

                <label for="confirmPassword">Confirm Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword">
                <div class="error" id="confirmError"><?php echo $confirmError ?? ""; ?></div>
            </fieldset>

            <button type="submit" id="createBtn">Create Account</button>
            <div id="finalMessage" style="color:<?php echo $messageColor ?? "red"; ?>;"><?php echo $message ?? ""; ?></div>
        </form>
        <p>Already have an account? <a href="login.php">Sign in</a></p>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

