<?php

session_start();

require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Profile.php";
require_once __DIR__ . "/../models/Validator.php";

$foodSearch = trim($_GET["foodSearch"] ?? "");
$category = $_GET["category"] ?? "";
$restaurantFilter = $_GET["restaurantFilter"] ?? "";
$dietTag = array();

if (isset($_GET["dietTag"]) && is_array($_GET["dietTag"])) {
    $dietTag = $_GET["dietTag"];
}

$restaurantModel = new Restaurant($conn);
$foodModel = new Food($conn);

// restaurants for the dropdown (and the ids allowed in the filter)
$restaurantOptions = array();

$restaurantResult = $restaurantModel->getAll();

while ($r = mysqli_fetch_assoc($restaurantResult)) {
    $restaurantOptions[] = $r;
}

$restaurantIds = array_column($restaurantOptions, "id");

$searchError = Validator::foodSearch($foodSearch, $category, $restaurantFilter, $dietTag, $restaurantIds);

// profile for the Profile Check column
$loggedIn = isset($_SESSION["id"]);
$profile = null;

if ($loggedIn) {
    $profileModel = new Profile($conn);
    $profile = $profileModel->find($_SESSION["id"]);
}

$rows = array();

if ($searchError == "") {
    $result = $foodModel->search($foodSearch, $category, $restaurantFilter, $dietTag);

    while ($row = mysqli_fetch_assoc($result)) {
        $row["check"] = $foodModel->check($row, $profile);
        $rows[] = $row;
    }
}

require __DIR__ . "/../views/explore.php";

?>
