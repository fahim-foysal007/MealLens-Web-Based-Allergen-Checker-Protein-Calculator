<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/Profile.php";
require_once __DIR__ . "/../models/Validator.php";
require_once __DIR__ . "/../models/Options.php";

$uid = $_SESSION["id"];

$profileModel = new Profile($conn);
$saved = $profileModel->find($uid);

$profileName = "";
$age = "";
$height = "";
$weight = "";
$weightUnit = "kg";
$activity = "";
$goal = "";
$allergies = array();
$diet = "none";
$avoid = "";
$severity = "";

if ($saved) {
    $profileName = $saved["name"];
    $age = $saved["age"];
    $height = $saved["height"];
    $weight = $saved["weight"];
    $weightUnit = $saved["weight_unit"];
    $activity = $saved["activity"];
    $goal = $saved["goal"];
    $allergies = Options::toList($saved["allergies"]);
    $diet = $saved["diet"];
    $avoid = $saved["avoid"];
    $severity = $saved["severity"];
}

if ($profileName == "") {
    $profileName = $_SESSION["fullName"];
}

$personalError = "";
$personalMessage = "";
$dietError = "";
$dietMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---------- Personal details form ----------
    if (isset($_POST["savePersonal"])) {

        $age = trim($_POST["age"] ?? "");
        $height = trim($_POST["height"] ?? "");
        $weight = trim($_POST["weight"] ?? "");
        $weightUnit = $_POST["weightUnit"] ?? "";
        $activity = $_POST["activity"] ?? "";
        $goal = $_POST["goal"] ?? "";

        list($profileName, $personalError) = Validator::name($_POST["profileName"] ?? "");

        if ($personalError == "" && $age != "" && (!ctype_digit($age) || $age < 1 || $age > 120)) {
            $personalError = "Age must be a whole number between 1 and 120";
        } else if ($personalError == "" && $height != "" && (!ctype_digit($height) || $height < 50 || $height > 250)) {
            $personalError = "Height must be a whole number between 50 and 250 cm";
        } else if ($personalError == "") {
            $personalError = Validator::weight($weight, $weightUnit);
        }

        if ($personalError == "" && !array_key_exists($activity, Options::$activities)) {
            $personalError = "Choose an activity level";
        } else if ($personalError == "" && !array_key_exists($goal, Options::$goals)) {
            $personalError = "Choose a fitness goal";
        }

        if ($personalError == "") {
            if ($profileModel->savePersonal($uid, $profileName, $age, $height, $weight, $weightUnit, $activity, $goal)) {
                $personalMessage = "Personal details saved successfully";
            } else {
                $personalError = "Could not save profile";
            }
        }
    }

    // ---------- Dietary form: save ----------
    if (isset($_POST["saveDiet"])) {

        $allergies = array();

        if (isset($_POST["allergy"]) && is_array($_POST["allergy"])) {
            $allergies = $_POST["allergy"];
        }

        $diet = $_POST["diet"] ?? "none";
        $avoid = trim($_POST["avoid"] ?? "");
        $severity = $_POST["severity"] ?? "";

        foreach ($allergies as $a) {
            if (!array_key_exists($a, Options::$allergies)) {
                $dietError = "Invalid allergy selected";
            }
        }

        if ($dietError == "" && !array_key_exists($diet, Options::$diets)) {
            $dietError = "Choose a valid dietary preference";
        } else if ($dietError == "" && strlen($avoid) > 200) {
            $dietError = "Custom avoid list is too long (200 characters max)";
        } else if ($dietError == "" && $avoid != "" && !preg_match("/^[A-Za-z ]+(,\s*[A-Za-z ]+)*$/", $avoid)) {
            $dietError = "Use letters only, separate items with commas. Example: mushroom, coconut";
        } else if ($dietError == "" && $severity != "" && !array_key_exists($severity, Options::$severities)) {
            $dietError = "Choose a valid severity";
        } else if ($dietError == "" && count($allergies) > 0 && $severity == "") {
            $dietError = "Choose an allergy severity for your selected allergies";
        }

        if ($dietError == "") {
            if ($profileModel->saveDiet($uid, $allergies, $diet, $avoid, $severity)) {
                $dietMessage = "Dietary profile saved successfully";
            } else {
                $dietError = "Could not save preferences";
            }
        }
    }

    // ---------- Dietary form: remove saved ----------
    if (isset($_POST["removeDiet"])) {

        $profileModel->clearDiet($uid);

        $allergies = array();
        $diet = "none";
        $avoid = "";
        $severity = "";

        $dietMessage = "Saved preferences removed";
    }
}

// protein target shown under the personal form (only when the details are complete)
$target = null;

if ($weight != "" && Validator::weight($weight, $weightUnit) == "" && array_key_exists($activity, Options::$activities) && array_key_exists($goal, Options::$goals)) {
    $target = Options::proteinTarget($weight, $weightUnit, $activity, $goal);
}

require __DIR__ . "/../views/profile.php";

?>
