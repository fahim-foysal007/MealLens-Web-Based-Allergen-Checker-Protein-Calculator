<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Menu </title>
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
                    <li><a href="restaurants.php" class="active">Restaurants</a></li>
                    <li><a href="explore.php">Explore Food</a></li>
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
                <li><a href="restaurants.php">Restaurant List</a></li>
                <li><a href="menu.php" class="active">Restaurant Menu</a></li>
            </ul>
        </nav>
        <h1>Restaurant Menu</h1>

        <?php if ($menuError != "") { ?>
        <div class="notice"><?php echo htmlspecialchars($menuError); ?> <a href="restaurants.php">Back to restaurants</a></div>
        <?php } else { ?>

        <div class="card">
            <img class="rest-banner" src="<?php echo Options::image("restaurants", $restaurant["name"]); ?>" alt="<?php echo htmlspecialchars($restaurant["name"]); ?>">
            <h3><?php echo htmlspecialchars($restaurant["name"]); ?></h3>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($restaurant["location"]); ?></p>
            <p><strong>Contact:</strong> <?php echo htmlspecialchars($restaurant["contact"]); ?></p>
        </div>

        <div class="table-wrap">
            <table>
                <caption>Menu</caption>
                <tr>
                    <th>Food Name</th>
                    <th>Price (Tk)</th>
                    <th>Description</th>
                    <th>Ingredient Information</th>
                    <th>Availability</th>
                    <th>Source / Last Updated</th>
                </tr>
                <?php
                $count = 0;

                while ($row = mysqli_fetch_assoc($result)) {
                    $count++;
                ?>
                <tr>
                    <td><img class="thumb" src="<?php echo Options::image("foods", $row["name"]); ?>" alt="" loading="lazy"><a href="food-details.php?id=<?php echo (int)$row["id"]; ?>"><?php echo htmlspecialchars($row["name"]); ?></a></td>
                    <td><?php echo $row["price"] + 0; ?></td>
                    <td><?php echo htmlspecialchars($row["description"]); ?></td>
                    <td><?php echo trim($row["ingredients"]) == "" ? "<span class=\"badge unknown\">Unknown</span>" : "Available"; ?></td>
                    <td><?php echo $row["available"] == 1 ? "Available" : "Not available"; ?></td>
                    <td><?php echo htmlspecialchars($row["source"]); ?>, <?php echo date("d M Y", strtotime($row["updated_at"])); ?></td>
                </tr>
                <?php } ?>
                <?php if ($count == 0) { ?>
                <tr><td colspan="6">No foods on this menu yet.</td></tr>
                <?php } ?>
            </table>
        </div>
        <p class="sample-note">Missing ingredient data is labelled Unknown. It is never treated as allergen-free.</p>

        <?php } ?>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

