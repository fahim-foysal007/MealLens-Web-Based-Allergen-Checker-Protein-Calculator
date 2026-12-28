<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <header>
        <div class="header-inner">
            <a class="logo" href="admin.php">MealLens Admin</a>
            <nav>
                <ul>
                    <?php foreach (array("admin.php" => "Dashboard", "admin-restaurants.php" => "Restaurants", "admin-foods.php" => "Foods", "admin-users.php" => "Users", "home.php" => "View Site", "logout.php" => "Sign Out") as $link => $label) { ?>
                    <li><a href="<?php echo $link; ?>" <?php if (basename($_SERVER["SCRIPT_NAME"]) == $link) { echo "class=\"active\""; } ?>><?php echo $label; ?></a></li>
                    <?php } ?>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main">
        <?php if (isset($_SESSION["flash"])) { ?>
        <div class="notice" style="color:<?php echo $_SESSION["flash"][1] ? "green" : "#b00020"; ?>;"><?php echo htmlspecialchars($_SESSION["flash"][0]); ?></div>
        <?php unset($_SESSION["flash"]); } ?>
