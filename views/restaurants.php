<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants </title>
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
                <li><a href="restaurants.php" class="active">Restaurant List</a></li>
                <li><a href="menu.php">Restaurant Menu</a></li>
            </ul>
        </nav>
        <h1>Restaurants</h1>
        <form class="search-form wide" method="get">
            <div>
                <label for="restSearch">Search by name or location:</label>
                <input type="search" id="restSearch" name="restSearch" placeholder="Example: Dhanmondi" value="<?php echo htmlspecialchars($restSearch ?? ""); ?>">
            </div>
            <div>
                <button type="submit">Search</button>
                <a href="restaurants.php" class="button secondary">Clear</a>
            </div>
        </form>
        <div class="error"><?php echo $searchError ?? ""; ?></div>
        <p class="sample-note">Showing active restaurants only.</p>

        <div class="grid">
            <?php
            $count = 0;

            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $count++;
            ?>
            <div class="card">
                <img class="card-img" src="<?php echo Options::image("restaurants", $row["name"]); ?>" alt="<?php echo htmlspecialchars($row["name"]); ?>" loading="lazy">
                <h3><?php echo htmlspecialchars($row["name"]); ?></h3>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($row["location"]); ?></p>
                <p><strong>Status:</strong> Active</p>
                <a class="button" href="menu.php?id=<?php echo (int)$row["id"]; ?>">View Menu</a>
            </div>
            <?php
                }
            }
            ?>
        </div>
        <?php if ($searchError == "" && $count == 0) { ?>
        <p class="sample-note">No restaurant matches your search. Try another name or location.</p>
        <?php } ?>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

