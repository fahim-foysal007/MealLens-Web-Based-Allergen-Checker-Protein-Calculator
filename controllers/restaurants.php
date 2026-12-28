<?php

session_start();

require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Validator.php";
require_once __DIR__ . "/../models/Options.php";

$restSearch = trim($_GET["restSearch"] ?? "");

$searchError = Validator::keyword($restSearch);

$result = null;

if ($searchError == "") {
    $restaurant = new Restaurant($conn);
    $result = $restaurant->getAll($restSearch);
}

require __DIR__ . "/../views/restaurants.php";

?>
