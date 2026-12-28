<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Profile.php";
require_once __DIR__ . "/../models/Options.php";

$foodModel = new Food($conn);
$profileModel = new Profile($conn);

$profile = $profileModel->find($_SESSION["id"]);

$foodId = trim($_GET["food"] ?? "");

$altError = "";
$baseFood = null;
$baseCheck = null;

if ($foodId != "") {
    if (!ctype_digit($foodId)) {
        $altError = "Invalid food.";
    } else {
        $baseFood = $foodModel->findById($foodId);

        if (!$baseFood) {
            $altError = "Food not found.";
        } else {
            $baseCheck = $foodModel->check($baseFood, $profile);
        }
    }
}

$alternatives = array();

if ($altError == "" && $profile) {

    $result = $foodModel->getAll();

    while ($f = mysqli_fetch_assoc($result)) {

        if ($f["available"] != 1 || ($baseFood && $f["id"] == $baseFood["id"])) {
            continue;
        }

        // with a chosen food, only offer the same category
        if ($baseFood && $f["category"] != $baseFood["category"]) {
            continue;
        }

        $c = $foodModel->check($f, $profile);

        if ($c["verdict"] == "safe") {
            $f["check"] = $c;

            if ($baseFood) {
                $f["reason"] = "Same category (" . Options::$categories[$f["category"]] . ") with no conflict with your profile";
            } else {
                $f["reason"] = "Fits your allergies and diet";
            }

            $alternatives[] = $f;
        }
    }
}

require __DIR__ . "/../views/alternatives.php";

?>
