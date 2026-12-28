<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommendations </title>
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
                    <li><a href="login.php">Sign In</a></li>
                    <?php } ?>
                    <li><a href="profile.php">My Profile</a></li>
                    <li><a href="restaurants.php">Restaurants</a></li>
                    <li><a href="explore.php">Explore Food</a></li>
                    <li><a href="check.php" class="active">Check Food</a></li>
                    <li><a href="protein-calculator.php">Protein Calculator</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main">
        <nav class="subnav">
            <ul>
                <li><a href="check.php">Check Food</a></li>
                <li><a href="alternatives.php">Alternatives</a></li>
                <li><a href="recommendations.php" class="active">Recommendations</a></li>
            </ul>
        </nav>
        <h1>Recommended Foods</h1>
        <p>These foods are chosen using your saved allergies and dietary preferences.
            <?php if ($profile && ($profile["goal"] == "gain" || $profile["goal"] == "loss")) { echo "Higher-protein foods are listed first for your goal."; } ?></p>

        <?php if (!$profile) { ?>
        <div class="notice">Save your allergies and diet in <a href="profile.php">My Profile</a> to get recommendations.</div>
        <?php } else { ?>

        <h2>Suitable foods for you</h2>
        <div class="grid">
            <?php foreach ($suitable as $f) { ?>
            <div class="card">
                <img class="card-img" src="<?php echo Options::image("foods", $f["name"]); ?>" alt="<?php echo htmlspecialchars($f["name"]); ?>" loading="lazy">
                <h3><?php echo htmlspecialchars($f["name"]); ?></h3>
                <p><?php echo htmlspecialchars($f["restaurant_name"]); ?> · <?php echo $f["protein"] + 0; ?> g protein · Tk <?php echo $f["price"] + 0; ?></p>
                <p>
                    <?php foreach (Options::toList($f["tags"]) as $t) { ?><span class="tag"><?php echo htmlspecialchars(ucfirst($t)); ?></span><?php } ?>
                </p>
                <a href="food-details.php?id=<?php echo (int)$f["id"]; ?>">View details</a>
            </div>
            <?php } ?>
        </div>
        <?php if (count($suitable) == 0) { ?>
        <p class="sample-note">No foods match your profile right now.</p>
        <?php } ?>

        <?php } ?>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

