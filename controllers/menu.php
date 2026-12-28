<?php

session_start();

require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";

$restaurantModel = new Restaurant($conn);
$foodModel = new Food($conn);

$id = trim($_GET["id"] ?? "");

$menuError = "";
$restaurant = null;
$result = null;

if ($id == "") {
    // no restaurant chosen: show the first active one
    $first = mysqli_fetch_assoc($restaurantModel->getAll());

    if ($first) {
        $restaurant = $first;
    } else {
        $menuError = "No restaurants are available right now.";
    }
} else if (!ctype_digit($id)) {
    $menuError = "Invalid restaurant.";
} else {
    $restaurant = $restaurantModel->findById($id);

    if (!$restaurant) {
        $menuError = "Restaurant not found.";
    }
}

if ($restaurant) {
    $result = $foodModel->getByRestaurant($restaurant["id"]);
}

require __DIR__ . "/../views/menu.php";

?>
