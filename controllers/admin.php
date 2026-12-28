<?php

session_start();

require_once __DIR__ . "/../models/Auth.php";
require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Options.php";
require_once __DIR__ . "/../models/Validator.php";

Auth::requireAdmin($conn);

$counts = array(
    "Restaurants" => array(mysqli_num_rows((new Restaurant($conn))->adminGetAll()), "admin-restaurants.php"),
    "Foods"       => array(mysqli_num_rows((new Food($conn))->adminGetAll()), "admin-foods.php"),
    "Users"       => array(mysqli_num_rows((new User($conn))->getAll()), "admin-users.php")
);

require __DIR__ . "/../views/admin.php";

?>
