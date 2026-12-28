<?php

session_start();

require_once __DIR__ . "/../models/Auth.php";
require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Options.php";
require_once __DIR__ . "/../models/Validator.php";

Auth::requireAdmin($conn);

$model = new Restaurant($conn);

// delete (POST only)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete"])) {

    Auth::checkToken();

    if ($model->delete($_POST["delete"])) {
        Auth::flash("Restaurant deleted.");
    } else {
        Auth::flash("Cannot delete: this restaurant still has foods. Delete them first, or set it to inactive.", false);
    }

    header("Location: admin-restaurants.php");
    exit();
}

$result = $model->adminGetAll();

require __DIR__ . "/../views/admin-restaurants.php";

?>
