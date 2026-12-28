<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alternative Foods </title>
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
                <li><a href="alternatives.php" class="active">Alternatives</a></li>
                <li><a href="recommendations.php">Recommendations</a></li>
            </ul>
        </nav>

        <?php if ($altError != "") { ?>
        <div class="notice"><?php echo htmlspecialchars($altError); ?> <a href="check.php">Check Food</a></div>
        <?php } else if (!$profile) { ?>
        <div class="notice">Save your allergies and diet in <a href="profile.php">My Profile</a> to see alternatives.</div>
        <?php } else { ?>

        <?php if ($baseFood) { ?>
        <h2>Instead of <?php echo htmlspecialchars($baseFood["name"]); ?></h2>
        <p>Verdict for this food: <?php $check = $baseCheck; require __DIR__ . "/verdict.php"; ?>
            <?php if ($baseCheck["verdict"] != "safe") { echo htmlspecialchars(ucfirst(implode("; ", $baseCheck["reasons"]))); } ?></p>
        <?php } ?>

        <h2>Alternatives that fit your profile</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Alternative</th>
                    <th>Restaurant</th>
                    <th>Reason</th>
                    <th>Profile Check</th>
                    <th>View</th>
                </tr>
                <?php foreach ($alternatives as $a) { ?>
                <tr>
                    <td><img class="thumb" src="<?php echo Options::image("foods", $a["name"]); ?>" alt="" loading="lazy"><?php echo htmlspecialchars($a["name"]); ?></td>
                    <td><?php echo htmlspecialchars($a["restaurant_name"]); ?></td>
                    <td><?php echo htmlspecialchars($a["reason"]); ?></td>
                    <td><?php $check = $a["check"]; require __DIR__ . "/verdict.php"; ?></td>
                    <td><a href="food-details.php?id=<?php echo (int)$a["id"]; ?>">View</a></td>
                </tr>
                <?php } ?>
                <?php if (count($alternatives) == 0) { ?>
                <tr><td colspan="5">No safe alternatives were found.</td></tr>
                <?php } ?>
            </table>
        </div>

        <?php } ?>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

