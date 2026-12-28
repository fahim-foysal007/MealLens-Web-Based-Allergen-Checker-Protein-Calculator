<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Food </title>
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
                <li><a href="check.php" class="active">Check Food</a></li>
                <li><a href="alternatives.php">Alternatives</a></li>
                <li><a href="recommendations.php">Recommendations</a></li>
            </ul>
        </nav>

        <h1>Check Food Against Your Profile</h1>

        <p>
            Select a food item to check its ingredients against your
            saved allergies and dietary preferences.
        </p>

        <div class="notice">
            <h3>Your Food Restrictions</h3>
            <?php
            $myAllergies = array();

            if ($profile) {
                foreach (Options::toList($profile["allergies"]) as $a) {
                    $myAllergies[] = Options::$allergies[$a];
                }
            }
            ?>
            <p><b>Allergies:</b> <?php echo count($myAllergies) > 0 ? htmlspecialchars(implode(", ", $myAllergies)) : "None saved"; ?></p>
            <p><b>Dietary Preference:</b> <?php echo $profile ? htmlspecialchars(Options::$diets[$profile["diet"]]) : "None saved"; ?></p>
            <p><a href="profile.php">Update My Profile</a></p>
        </div>

        <form id="checkForm" method="get">

            <fieldset>
                <legend>Select Restaurant and Food</legend>

                <label for="selectRestaurant">Select Restaurant:</label>
                <select id="selectRestaurant" name="selectRestaurant">
                    <option value="">Choose a restaurant</option>
                    <?php foreach ($restaurants as $r) { ?>
                    <option value="<?php echo (int)$r["id"]; ?>" <?php if ($selectRestaurant == $r["id"]) { echo "selected"; } ?>><?php echo htmlspecialchars($r["name"]); ?></option>
                    <?php } ?>
                </select>

                <br><br>

                <label for="selectFood">Select Food:</label>
                <select id="selectFood" name="selectFood">
                    <option value="">Choose a food item</option>
                    <?php foreach ($allFoods as $f) { ?>
                    <option value="<?php echo (int)$f["id"]; ?>" data-restaurant="<?php echo (int)$f["restaurant_id"]; ?>" <?php if ($selectFood == $f["id"]) { echo "selected"; } ?>><?php echo htmlspecialchars($f["name"]); ?> (<?php echo htmlspecialchars($f["restaurant_name"]); ?>)</option>
                    <?php } ?>
                </select>

                <div class="error" id="foodError"><?php echo $foodError ?? ""; ?></div>

            </fieldset>

            <button type="submit">Check Food</button>

        </form>

        <script>
        // show only the foods of the chosen restaurant (the server checks this again)
        var rest = document.getElementById("selectRestaurant");
        var food = document.getElementById("selectFood");

        function filterFoods()
        {
            for(var i = 1; i < food.options.length; i++)
            {
                var o = food.options[i];
                var show = (rest.value == "" || o.getAttribute("data-restaurant") == rest.value);
                o.hidden = !show;
                o.disabled = !show;
            }

            if(food.selectedIndex > 0 && food.options[food.selectedIndex].disabled)
            {
                food.selectedIndex = 0;
            }
        }

        rest.addEventListener("change", filterFoods);
        filterFoods();
        </script>

        <?php if ($check) { ?>

        <h2>Checking Result</h2>

        <p class="sample-note">
            Result based on your saved allergy profile.
        </p>

        <div class="result <?php echo $check["verdict"] == "avoid" ? "avoid" : ""; ?>">

            <h3>Verdict: <?php require __DIR__ . "/verdict.php"; ?></h3>

            <p>
                <img class="thumb" src="<?php echo Options::image("foods", $food["name"]); ?>" alt=""><b>Food:</b> <a href="food-details.php?id=<?php echo (int)$food["id"]; ?>"><?php echo htmlspecialchars($food["name"]); ?></a>
                (<?php echo htmlspecialchars($food["restaurant_name"]); ?>)
            </p>

            <p>
                <strong>Reason:</strong>
                <?php
                if ($check["verdict"] == "safe") {
                    echo "No conflict with your allergies or dietary preference was found in the listed ingredients.";
                } else {
                    echo htmlspecialchars(ucfirst(implode("; ", $check["reasons"]))) . ".";
                }
                ?>
            </p>

            <?php if (count($check["matches"]) > 0) { ?>
            <h3>Matched Ingredients</h3>

            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Ingredient</th>
                        <th>Detected Allergen</th>
                    </tr>
                    <?php foreach ($check["matches"] as $m) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars(ucfirst($m[0])); ?></td>
                        <td><?php echo htmlspecialchars($m[1]); ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            <?php } ?>

            <p><a href="alternatives.php?food=<?php echo (int)$food["id"]; ?>">See Alternative Foods</a></p>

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

