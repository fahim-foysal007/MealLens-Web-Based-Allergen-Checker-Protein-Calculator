<?php

session_start();

require_once __DIR__ . "/../models/Auth.php";
require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Options.php";
require_once __DIR__ . "/../models/Validator.php";

Auth::requireAdmin($conn);

$model = new Food($conn);

// delete (POST only)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete"])) {

    Auth::checkToken();

    if ($model->delete($_POST["delete"])) {
        Auth::flash("Food deleted.");
    } else {
        Auth::flash("Cannot delete: users have this food in their protein log. Edit it and untick Available instead.", false);
    }

    header("Location: admin-foods.php");
    exit();
}

$result = $model->adminGetAll();

require __DIR__ . "/../views/admin-foods.php";

?>
