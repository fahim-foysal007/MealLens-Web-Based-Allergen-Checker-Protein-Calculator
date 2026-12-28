<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Profile.php";
require_once __DIR__ . "/../models/Options.php";

$restaurantModel = new Restaurant($conn);
$foodModel = new Food($conn);
$profileModel = new Profile($conn);

$profile = $profileModel->find($_SESSION["id"]);

$restaurants = array();
$restaurantResult = $restaurantModel->getAll();

while ($r = mysqli_fetch_assoc($restaurantResult)) {
    $restaurants[] = $r;
}

$allFoods = array();
$foodResult = $foodModel->getAll();

while ($f = mysqli_fetch_assoc($foodResult)) {
    $allFoods[] = $f;
}

$selectRestaurant = "";
$selectFood = "";
$foodError = "";
$food = null;
$check = null;

// the form is sent with GET; a link from Food Details sends only ?food=ID
if (isset($_GET["selectRestaurant"]) || isset($_GET["selectFood"]) || isset($_GET["food"])) {

    $selectRestaurant = trim($_GET["selectRestaurant"] ?? "");
    $selectFood = trim($_GET["selectFood"] ?? ($_GET["food"] ?? ""));

    $fromForm = isset($_GET["selectRestaurant"]);

    if ($fromForm && $selectRestaurant == "") {
        $foodError = "Choose a restaurant";
    } else if ($selectFood == "") {
        $foodError = "Choose a food item";
    } else if (!ctype_digit($selectFood)) {
        $foodError = "Invalid food";
    } else {
        $food = $foodModel->findById($selectFood);

        if (!$food) {
            $foodError = "Food not found";
        } else if ($fromForm && $food["restaurant_id"] != $selectRestaurant) {
            $foodError = "That food does not belong to the selected restaurant";
            $food = null;
        } else {
            $selectRestaurant = $food["restaurant_id"];
            $check = $foodModel->check($food, $profile);
        }
    }
}

require __DIR__ . "/../views/check.php";

?>
