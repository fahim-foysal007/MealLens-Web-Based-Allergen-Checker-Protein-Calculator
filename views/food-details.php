<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Details </title>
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
                    <li><a href="explore.php" class="active">Explore Food</a></li>
                    <li><a href="check.php">Check Food</a></li>
                    <li><a href="protein-calculator.php">Protein Calculator</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main">
        <nav class="subnav">
            <ul>
                <li><a href="explore.php">Search Food</a></li>
                <li><a href="food-details.php" class="active">Food Details</a></li>
            </ul>
        </nav>
        <h1>Food Details</h1>

        <?php if ($detailError != "") { ?>
        <div class="notice"><?php echo htmlspecialchars($detailError); ?> <a href="explore.php">Search Food</a></div>
        <?php } else { ?>

        <?php if ($message != "") { ?>
        <div class="notice"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>

        <div class="card">
            <img class="detail-img" src="<?php echo Options::image("foods", $food["name"]); ?>" alt="<?php echo htmlspecialchars($food["name"]); ?>">
            <h2><?php echo htmlspecialchars($food["name"]); ?></h2>
            <p><?php echo htmlspecialchars($food["description"]); ?></p>
            <div class="grid">
                <div>
                    <p><b>Restaurant:</b> <?php echo htmlspecialchars($food["restaurant_name"]); ?></p>
                    <p><b>Price:</b> Tk <?php echo $food["price"] + 0; ?></p>
                    <p><b>Protein per serving:</b> <?php echo $food["protein"] + 0; ?> g</p>
                    <p><b>Availability:</b> <?php echo $food["available"] == 1 ? "Available" : "Not available"; ?></p>
                </div>
                <div>
                    <p><b>Data source:</b> <?php echo htmlspecialchars($food["source"]); ?></p>
                    <p><b>Status:</b> <span class="tag">Verified on <?php echo date("d M Y", strtotime($food["updated_at"])); ?></span></p>
                    <?php if ($check) { ?>
                    <p><b>Profile check:</b> <?php require __DIR__ . "/verdict.php"; ?></p>
                    <?php } ?>
                </div>
            </div>
        </div>

        <h2>Ingredients</h2>
        <div class="card">
            <?php $ingredients = Options::toList($food["ingredients"]); ?>
            <?php if (count($ingredients) == 0) { ?>
            <p><span class="badge unknown">Unknown</span> No ingredient information has been provided.</p>
            <?php } else { ?>
            <ul>
                <?php foreach ($ingredients as $i) { ?>
                <li><?php echo htmlspecialchars(ucfirst($i)); ?></li>
                <?php } ?>
            </ul>
            <?php } ?>
        </div>

        <h2>Tags</h2>
        <?php
        $allergenTags = Options::toList($food["allergens"]);
        $mayContain = Options::toList($food["may_contain"]);
        $dietTags = Options::toList($food["tags"]);
        ?>
        <p><b>Allergen tags:</b>
            <?php if (count($allergenTags) == 0) { echo "None listed"; } ?>
            <?php foreach ($allergenTags as $t) { ?><span class="tag"><?php echo htmlspecialchars(Options::$allergies[$t] ?? $t); ?></span><?php } ?>
        </p>
        <p><b>May contain:</b>
            <?php if (count($mayContain) == 0) { echo "None listed"; } ?>
            <?php foreach ($mayContain as $t) { ?><span class="tag"><?php echo htmlspecialchars(Options::$allergies[$t] ?? $t); ?></span><?php } ?>
        </p>
        <p><b>Dietary tags:</b>
            <?php if (count($dietTags) == 0) { echo "None listed"; } ?>
            <?php foreach ($dietTags as $t) { ?><span class="tag"><?php echo htmlspecialchars(ucfirst($t)); ?></span><?php } ?>
        </p>

        <p>
            <a class="button" href="check.php?food=<?php echo (int)$food["id"]; ?>">Check against my profile</a>
            <a class="button secondary" href="alternatives.php?food=<?php echo (int)$food["id"]; ?>">Find alternatives</a>
        </p>

        <?php if (isset($_SESSION["id"])) { ?>
        <form method="post" style="max-width:400px;">
            <p>Ate this today? Add its protein to your daily progress.</p>
            <button type="submit" name="addLog">Add to today's protein log</button>
        </form>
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

