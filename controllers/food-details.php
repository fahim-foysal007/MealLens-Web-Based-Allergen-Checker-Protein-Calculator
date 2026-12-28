<?php

session_start();

require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Profile.php";
require_once __DIR__ . "/../models/ProteinLog.php";

$foodModel = new Food($conn);

$id = trim($_GET["id"] ?? "");

$detailError = "";
$message = "";
$food = null;
$check = null;

if ($id == "") {
    $detailError = "Choose a food from Search Food or a restaurant menu to see its details.";
} else if (!ctype_digit($id)) {
    $detailError = "Invalid food.";
} else {
    $food = $foodModel->findById($id);

    if (!$food) {
        $detailError = "Food not found.";
    }
}

// add to today's protein log
if ($food && $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["addLog"])) {

    if (!isset($_SESSION["id"])) {
        header("Location: login.php");
        exit();
    }

    $log = new ProteinLog($conn);

    if ($food["available"] != 1) {
        $message = "This food is not available right now.";
    } else if ($log->add($_SESSION["id"], $food["id"])) {
        $message = "Added to today's protein log.";
    } else {
        $message = "Could not add to the log.";
    }
}

if ($food && isset($_SESSION["id"])) {
    $profileModel = new Profile($conn);
    $check = $foodModel->check($food, $profileModel->find($_SESSION["id"]));
}

require __DIR__ . "/../views/food-details.php";

?>
