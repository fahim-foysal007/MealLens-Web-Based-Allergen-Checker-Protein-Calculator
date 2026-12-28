<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In </title>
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
        <h1>Sign In</h1>
        <form id="loginForm" method="post">
            <fieldset>
                <legend>Your Account</legend>

                <label for="loginContact">Email or Phone Number:</label>
                <input type="text" id="loginContact" name="loginContact" value="<?php echo htmlspecialchars($loginContact ?? ""); ?>">
                <div class="error" id="loginError"><?php echo $loginError ?? ""; ?></div>

                <label for="loginPassword">Password:</label>
                <input type="password" id="loginPassword" name="loginPassword">
            </fieldset>

            <button type="submit" id="signInBtn">Sign In</button>
            <p><a href="forgot-password.php">Forgot Password?</a></p>
        </form>
        <p>New to MealLens? <a href="register.php">Create an account</a></p>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

