<?php

// Called by the JavaScript on the Explore page (AJAX). Returns table rows only.

session_start();

require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Profile.php";
require_once __DIR__ . "/../models/Validator.php";

$foodSearch = trim($_POST["foodSearch"] ?? "");
$category = $_POST["category"] ?? "";
$restaurantFilter = $_POST["restaurantFilter"] ?? "";
$dietTag = array();

if (isset($_POST["dietTag"]) && is_array($_POST["dietTag"])) {
    $dietTag = $_POST["dietTag"];
}

$restaurantModel = new Restaurant($conn);
$foodModel = new Food($conn);

$restaurantIds = array();

$restaurantResult = $restaurantModel->getAll();

while ($r = mysqli_fetch_assoc($restaurantResult)) {
    $restaurantIds[] = $r["id"];
}

$searchError = Validator::foodSearch($foodSearch, $category, $restaurantFilter, $dietTag, $restaurantIds);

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

require __DIR__ . "/../views/exploreRows.php";

?>
