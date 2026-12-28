<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password </title>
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
                    <li><a href="login.php" class="active">Sign In</a></li>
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
        <h1>Reset Password</h1>
        <form method="post">
            <fieldset>
                <legend>Your Account</legend>

                <label for="contact">Email or Phone Number:</label>
                <input type="text" id="contact" name="contact" value="<?php echo htmlspecialchars($contact); ?>">
                <div class="error"><?php echo $contactError; ?></div>

                <label for="fullName">Full Name:</label>
                <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName); ?>">
                <div class="error"><?php echo $nameError; ?></div>

                <label for="password">New Password:</label>
                <input type="password" id="password" name="password">
                <div class="error"><?php echo $passwordError; ?></div>

                <label for="confirmPassword">Confirm New Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword">
                <div class="error"><?php echo $confirmError; ?></div>
            </fieldset>

            <button type="submit">Reset Password</button>
            <p><?php echo $success; ?></p>
        </form>
        <p><a href="login.php">Back to Sign In</a></p>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

