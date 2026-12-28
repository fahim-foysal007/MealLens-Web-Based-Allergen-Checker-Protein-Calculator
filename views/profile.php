<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile </title>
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
                    <li><a href="profile.php" class="active">My Profile</a></li>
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
        <h1>My Profile</h1>

        <p class="profile-intro">
            Hello! <?php echo htmlspecialchars($profileName ?? ""); ?>. Welcome to your MealLens profile.
            Manage your personal details, dietary preferences,
            and allergies to get food recommendations tailored just for you.
        </p>

        <h2>Personal Profile</h2>
        <form id="personalForm" method="post">
            <fieldset>
                <legend>Personal Details</legend>

                <label for="profileName">Name:</label>
                <input type="text" id="profileName" name="profileName" value="<?php echo htmlspecialchars($profileName ?? ""); ?>">

                <div class="two-col">
                    <div>
                        <label for="age">Age <span class="optional">(optional)</span>:</label>
                        <input type="number" id="age" name="age" min="1" max="120" value="<?php echo htmlspecialchars($age ?? ""); ?>">
                    </div>
                    <div>
                        <label for="height">Height in cm <span class="optional">(optional)</span>:</label>
                        <input type="number" id="height" name="height" min="50" max="250" value="<?php echo htmlspecialchars($height ?? ""); ?>">
                    </div>
                    <div>
                        <label for="weight">Weight:</label>
                        <input type="number" id="weight" name="weight" min="1" step="0.1" value="<?php echo htmlspecialchars($weight ?? ""); ?>">
                    </div>
                    <div>
                        <label for="weightUnit">Weight Unit:</label>
                        <select id="weightUnit" name="weightUnit">
                            <option value="kg" <?php if ($weightUnit == "kg") { echo "selected"; } ?>>kg</option>
                            <option value="lb" <?php if ($weightUnit == "lb") { echo "selected"; } ?>>lb</option>
                        </select>
                    </div>
                    <div>
                        <label for="activity">Activity Level:</label>
                        <select id="activity" name="activity">
                            <option value="">Choose one</option>
                            <?php foreach (Options::$activities as $key => $label) { ?>
                            <option value="<?php echo $key; ?>" <?php if ($activity == $key) { echo "selected"; } ?>><?php echo $label; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div>
                        <label for="goal">Fitness Goal:</label>
                        <select id="goal" name="goal">
                            <option value="">Choose one</option>
                            <?php foreach (Options::$goals as $key => $label) { ?>
                            <option value="<?php echo $key; ?>" <?php if ($goal == $key) { echo "selected"; } ?>><?php echo $label; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="error" id="personalError"><?php echo $personalError ?? ""; ?></div>
                <div style="color:green;"><?php echo $personalMessage ?? ""; ?></div>
                <?php if ($target) { ?>
                <p><b>Estimated daily protein target:</b> <?php echo $target[0]; ?> g per day
                    (<?php echo $target[2]; ?> kg × <?php echo $target[1]; ?> g)</p>
                <?php } ?>
                <p class="help">We ask for your weight and activity level only to estimate your daily protein target.
                    Age and height are optional.</p>
            </fieldset>
            <button type="submit" name="savePersonal">Save Profile</button>
        </form>

        <h2>Dietary and Allergy Profile</h2>
        <form id="dietForm" method="post">
            <fieldset>
                <legend>Allergy Checklist</legend>
                <div class="checks">
                    <?php foreach (Options::$allergies as $key => $label) { ?>
                    <label class="inline"><input type="checkbox" name="allergy[]" value="<?php echo $key; ?>" <?php if (in_array($key, $allergies)) { echo "checked"; } ?>><?php echo $label; ?></label>
                    <?php } ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Dietary Preference</legend>
                <?php foreach (Options::$diets as $key => $label) { ?>
                <label class="inline"><input type="radio" name="diet" value="<?php echo $key; ?>" <?php if ($diet == $key) { echo "checked"; } ?>><?php echo $label; ?></label>
                <?php } ?>
            </fieldset>

            <fieldset>
                <legend>Other Details</legend>
                <label for="avoid">Custom Avoid Ingredients:</label>
                <input type="text" id="avoid" name="avoid"
                    placeholder="Separate items with commas. Example: mushroom, coconut" value="<?php echo htmlspecialchars($avoid ?? ""); ?>">

                <label for="severity">Allergy Severity <span class="optional">(optional)</span>:</label>
                <select id="severity" name="severity">
                    <option value="">Not specified</option>
                    <?php foreach (Options::$severities as $key => $label) { ?>
                    <option value="<?php echo $key; ?>" <?php if ($severity == $key) { echo "selected"; } ?>><?php echo $label; ?></option>
                    <?php } ?>
                </select>
            </fieldset>

            <div class="error"><?php echo $dietError ?? ""; ?></div>
            <div style="color:green;"><?php echo $dietMessage ?? ""; ?></div>

            <button type="submit" name="saveDiet">Save Profile</button>
            <button type="submit" name="removeDiet" class="secondary">Remove Saved Preferences</button>
            <p class="help">Profile settings do not replace professional medical advice.</p>
        </form>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

