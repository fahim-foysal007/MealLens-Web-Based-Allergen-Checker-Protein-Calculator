<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protein Calculator </title>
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
                    <li><a href="check.php">Check Food</a></li>
                    <li><a href="protein-calculator.php" class="active">Protein Calculator</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>

        <h1>Daily Protein Calculator</h1>

        <p>Calculate how much protein you need every day.</p>

        <form id="proteinForm" method="get">

            <h2>Your Details</h2>

            <label for="calcWeight">Body Weight:</label>
            <input type="number" id="calcWeight" name="calcWeight" step="0.1" value="<?php echo htmlspecialchars($calcWeight ?? ""); ?>">

            <label for="calcUnit">Weight Unit:</label>
            <select id="calcUnit" name="calcUnit">
                <option value="kg" <?php if ($calcUnit == "kg") { echo "selected"; } ?>>kg</option>
                <option value="lb" <?php if ($calcUnit == "lb") { echo "selected"; } ?>>lb</option>
            </select>

            <label for="calcActivity">Activity Level:</label>
            <select id="calcActivity" name="calcActivity">
                <?php foreach (Options::$activities as $key => $label) { ?>
                <option value="<?php echo $key; ?>" <?php if ($calcActivity == $key) { echo "selected"; } ?>><?php echo $label; ?></option>
                <?php } ?>
            </select>

            <label for="calcGoal">Fitness Goal:</label>
            <select id="calcGoal" name="calcGoal">
                <?php foreach (Options::$goals as $key => $label) { ?>
                <option value="<?php echo $key; ?>" <?php if ($calcGoal == $key) { echo "selected"; } ?>><?php echo $label; ?></option>
                <?php } ?>
            </select>

            <div class="error"><?php echo $calcError ?? ""; ?></div>

            <button type="submit">Calculate</button>

        </form>

        <?php if ($target) { ?>

        <h2>Estimated Daily Protein Target</h2>

        <div class="result">
            <h2><?php echo $target[0]; ?> g per day</h2>
            <p><?php echo $target[2]; ?> kg × <?php echo $target[1]; ?> g protein</p>
        </div>

        <h2>Today's Progress</h2>

        <?php if (!$loggedIn) { ?>
        <div class="notice"><a href="login.php">Sign in</a> to log the foods you eat and track your progress.</div>
        <?php } else {
            $percent = ($target[0] > 0) ? min(100, round($eaten / $target[0] * 100)) : 0;
        ?>
        <div class="result">
            <p><b><?php echo $eaten + 0; ?> g</b> of <?php echo $target[0]; ?> g (<?php echo $percent; ?>%)
                <?php if ($eaten >= $target[0]) { echo "— target reached!"; } else { echo "— " . ($target[0] - $eaten) . " g to go"; } ?></p>
            <div style="background:#d5e4dc;border-radius:8px;height:16px;">
                <div style="background:#315f52;border-radius:8px;height:16px;width:<?php echo $percent; ?>%;"></div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <tr><th>Food eaten today</th><th>Protein (g)</th><th>Remove</th></tr>
                <?php foreach ($log as $entry) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($entry["name"]); ?></td>
                    <td><?php echo $entry["protein"] + 0; ?></td>
                    <td>
                        <form method="post" style="margin:0;padding:0;border:none;box-shadow:none;">
                            <input type="hidden" name="logId" value="<?php echo (int)$entry["id"]; ?>">
                            <button type="submit" name="removeLog" class="secondary" style="margin:0;padding:4px 12px;">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
                <?php if (count($log) == 0) { ?>
                <tr><td colspan="3">Nothing logged today. Open a food in <a href="explore.php">Explore Food</a> and press "Add to today's protein log".</td></tr>
                <?php } ?>
            </table>
        </div>
        <?php } ?>

        <?php } ?>

        <h2>Protein Factors</h2>

        <div class="table-wrap">
        <table>
            <tr>
                <th>Activity Level</th>
                <th>Maintain</th>
                <th>Muscle Gain</th>
                <th>Weight Loss</th>
            </tr>
            <?php foreach (Options::$activities as $key => $label) { ?>
            <tr>
                <td><?php echo $label; ?></td>
                <td><?php echo number_format(Options::$factors[$key]["maintain"], 1); ?></td>
                <td><?php echo number_format(Options::$factors[$key]["gain"], 1); ?></td>
                <td><?php echo number_format(Options::$factors[$key]["loss"], 1); ?></td>
            </tr>
            <?php } ?>
        </table>
        </div>

        <p>
            This is a general estimate, not medical advice.
        </p>

    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

