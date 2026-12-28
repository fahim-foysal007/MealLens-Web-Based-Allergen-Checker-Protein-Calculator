<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home </title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <header>
        <div class="header-inner">
            <a class="logo" href="home.php">MealLens</a>
            <nav>
                <ul>
                    <li><a href="home.php" class="active">Home</a></li>
                    <?php if (isset($_SESSION["id"])) { ?>
                    <li><a href="logout.php">Sign Out</a></li>
                    <?php if (($_SESSION["role"] ?? "") == "admin") { ?><li><a href="admin.php">Admin</a></li><?php } ?>
                    <?php } else { ?>
                    <li><a href="login.php">Sign In</a></li>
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
        <div class="hero">
            <h1>MealLens</h1><br>
            <?php if (isset($_SESSION["id"])) { ?>
            <p>Welcome back, <b><?php echo htmlspecialchars($_SESSION["fullName"] ?? ""); ?></b>.</p>
            <?php } ?>
            <p><b><i>Know what is in your food..<br> And whether it fits you..</i></b></p>
            <a class="button" href="profile.php"><?php echo isset($_SESSION["id"]) ? "Open my profile" : "Set up my profile"; ?></a>
            <a class="button secondary" href="explore.php">Explore food</a>

        </div>
<hr>
        <h1 style="text-align: center;">How it works</h1>
        <hr>
        <ol class="steps">
            <li><b>Save your profile.</b> Choose your allergies, diet and personal details.</li>
            <li><b>Pick a food.</b> Browse restaurant menus .</li>
            <li><b>Read the result.</b> See which ingredient caused the result.</li>
            <li><b>Find alternatives and protein.</b> Get safer options.</li>
        </ol>
<hr>
        <h1 style="text-align: center">What you can do</h1><hr>
        <div class="grid">
            <div class="card">
                <h3>Profile</h3>
                <p>Save your dietary profile.</p>
                <a href="profile.php">Open profile</a>
            </div>
            <div class="card">
                <h3>Restaurants and menus</h3>
                <p>Browse restaurants and food ingredients.</p>
                <a href="restaurants.php">View restaurants</a>
            </div>
            <div class="card">
                <h3>Explore food</h3>
                <p>Search and filter foods.</p>
                <a href="explore.php">Search food</a>
            </div>
            <div class="card">
                <h3>Check food</h3>
                <p>Compare with your allergy profile.</p>
                <a href="check.php">Check a dish</a>
            </div>
            <div class="card">
                <h3>Protein tools</h3>
                <p>Estimate your daily target and see progress.</p>
                <a href="protein-calculator.php">Open protein tools</a>
            </div>
        </div>

        <div class="notice">
            <b>Important:</b> MealLens is informational guidance, not medical advice.
        </div>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

