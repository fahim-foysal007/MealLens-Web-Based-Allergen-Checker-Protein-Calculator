<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Food </title>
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
                <li><a href="explore.php" class="active">Search Food</a></li>
                <li><a href="food-details.php">Food Details</a></li>
            </ul>
        </nav>
        <h1>Explore Food</h1>
        <form class="search-form wide" id="searchForm" method="get">
            <div>
                <label for="foodSearch">Food name or keyword:</label>
                <input type="search" id="foodSearch" name="foodSearch" value="<?php echo htmlspecialchars($foodSearch ?? ""); ?>" onkeyup="searchFood()">
            </div>
            <div>
                <label for="category">Food Category:</label>
                <select id="category" name="category" onchange="searchFood()">
                    <option value="">All categories</option>
                    <?php foreach (Options::$categories as $key => $label) { ?>
                    <option value="<?php echo $key; ?>" <?php if ($category == $key) { echo "selected"; } ?>><?php echo $label; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="restaurantFilter">Restaurant:</label>
                <select id="restaurantFilter" name="restaurantFilter" onchange="searchFood()">
                    <option value="">All restaurants</option>
                    <?php foreach ($restaurantOptions as $r) { ?>
                    <option value="<?php echo (int)$r["id"]; ?>" <?php if ($restaurantFilter == $r["id"]) { echo "selected"; } ?>><?php echo htmlspecialchars($r["name"]); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <fieldset>
                    <legend>Dietary Filter</legend>
                    <?php foreach (Options::$dietTags as $t) { ?>
                    <label class="inline"><input type="checkbox" name="dietTag[]" value="<?php echo $t; ?>" onchange="searchFood()" <?php if (in_array($t, $dietTag)) { echo "checked"; } ?>><?php echo ucfirst($t); ?></label>
                    <?php } ?>
                </fieldset>
            </div>
            <div>
                <button type="submit">Search</button>
                <a href="explore.php" class="button secondary">Clear</a>
            </div>
        </form>

        <?php if ($loggedIn && !$profile) { ?>
        <p class="notice">Your profile is empty. <a href="profile.php">Save your allergies and diet</a> to see Profile Check results.</p>
        <?php } else if (!$loggedIn) { ?>
        <p class="notice"><a href="login.php">Sign in</a> to see how each food matches your allergies and diet.</p>
        <?php } ?>

        <h2>Search Results</h2>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Food</th>
                    <th>Restaurant</th>
                    <th>Category</th>
                    <th>Tags</th>
                    <th>Profile Check</th>
                    <th>Details</th>
                </tr>
                <tbody id="result">
                <?php require __DIR__ . "/exploreRows.php"; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
    // live search: sends the form to exploreSearch.php and shows the returned rows
    function searchFood()
    {
        var form = document.getElementById("searchForm");
        var data = new URLSearchParams(new FormData(form)).toString();

        var xhr = new XMLHttpRequest();

        xhr.onreadystatechange = function()
        {
            if(xhr.readyState == 4 && xhr.status == 200)
            {
                document.getElementById("result").innerHTML = xhr.responseText;
            }
        };

        xhr.open("POST", "exploreSearch.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.send(data);
    }
    </script>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

