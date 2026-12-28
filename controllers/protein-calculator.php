<?php

session_start();

require_once __DIR__ . "/../models/Profile.php";
require_once __DIR__ . "/../models/ProteinLog.php";
require_once __DIR__ . "/../models/Validator.php";
require_once __DIR__ . "/../models/Options.php";

$calcWeight = "50";
$calcUnit = "kg";
$calcActivity = "sedentary";
$calcGoal = "maintain";
$calcError = "";

$loggedIn = isset($_SESSION["id"]);

$logModel = new ProteinLog($conn);

if ($loggedIn) {

    // start from the saved profile when there is one
    $profileModel = new Profile($conn);
    $profile = $profileModel->find($_SESSION["id"]);

    if ($profile && $profile["weight"] != "") {
        $calcWeight = rtrim(rtrim($profile["weight"], "0"), ".");
        $calcUnit = $profile["weight_unit"];

        if (array_key_exists($profile["activity"], Options::$activities)) {
            $calcActivity = $profile["activity"];
        }

        if (array_key_exists($profile["goal"], Options::$goals)) {
            $calcGoal = $profile["goal"];
        }
    }

    // remove an entry from today's log
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["removeLog"])) {

        if (isset($_POST["logId"]) && ctype_digit($_POST["logId"])) {
            $logModel->remove($_SESSION["id"], $_POST["logId"]);
        }

        header("Location: protein-calculator.php");
        exit();
    }
}

// values from the form
if (isset($_GET["calcWeight"])) {

    $calcWeight = trim($_GET["calcWeight"]);
    $calcUnit = $_GET["calcUnit"] ?? "";
    $calcActivity = $_GET["calcActivity"] ?? "";
    $calcGoal = $_GET["calcGoal"] ?? "";

    $calcError = Validator::weight($calcWeight, $calcUnit);

    if ($calcError == "" && !array_key_exists($calcActivity, Options::$activities)) {
        $calcError = "Choose an activity level";
    } else if ($calcError == "" && !array_key_exists($calcGoal, Options::$goals)) {
        $calcError = "Choose a fitness goal";
    }
}

$target = null;

if ($calcError == "") {
    $target = Options::proteinTarget($calcWeight, $calcUnit, $calcActivity, $calcGoal);
}

// today's progress
$log = array();
$eaten = 0;

if ($loggedIn) {
    $logResult = $logModel->today($_SESSION["id"]);

    while ($entry = mysqli_fetch_assoc($logResult)) {
        $log[] = $entry;
        $eaten = $eaten + $entry["protein"];
    }
}

require __DIR__ . "/../views/protein-calculator.php";

?>
