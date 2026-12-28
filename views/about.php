<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About </title>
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
                    <li><a href="protein-calculator.php">Protein Calculator</a></li>
                    <li><a href="about.php" class="active">About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main">
        <h1>About MealLens</h1>
        <div class="card">
            <h2>Purpose</h2>
            <p>MealLens helps people with food allergies or dietary needs understand what is in their food, and helps
                health-conscious users estimate and track their daily protein.</p>
        </div>

        <h2>How results are decided</h2>
        <ul>
            <li>MealLens compares the stored ingredient list of a food with your allergies and the ingredients you avoid.</li>
            <li>Known aliases are mapped to allergen groups, for example ghee and yogurt are both milk products.</li>
            <li>Missing ingredient information is shown as <strong>unknown</strong>. It is never treated as allergen-free.</li>
        </ul>

        <h2>Data accuracy</h2>
        <ul>
            <li>Restaurant and food data is entered or verified by an administrator or an authorized restaurant manager.</li>
            <li>Each food shows its data source or verification status when available.</li>
            <li>Cross-contact information is shown only when supplied by the restaurant or manufacturer.</li>
        </ul>

        <h2>Disclaimers</h2>
        <div class="notice">
            <strong>Food safety:</strong> Allergy results are not medical guarantees. Confirm ingredients and cross-contact
            risks directly with the restaurant or manufacturer.
        </div>
        <div class="notice">
            <strong>Nutrition:</strong> Protein targets and food values are estimates and are not medical advice. People
            under 18, or with a medical condition such as kidney disease or pregnancy, should ask a doctor or dietitian.
        </div>
    </main>

    <footer>
        <p>
            © <?php echo date("Y"); ?> MealLens. All rights reserved.
        </p>
    </footer>

</body>

</html>

