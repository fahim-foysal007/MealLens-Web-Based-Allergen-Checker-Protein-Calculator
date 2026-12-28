<?php

session_start();

require_once __DIR__ . "/../models/Auth.php";
require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Options.php";
require_once __DIR__ . "/../models/Validator.php";

Auth::requireAdmin($conn);

$model = new User($conn);

// delete (POST only)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete"])) {

    Auth::checkToken();

    if ($model->delete($_POST["delete"])) {
        Auth::flash("User deleted.");
    } else {
        Auth::flash("Could not delete this account (admin accounts are protected).", false);
    }

    header("Location: admin-users.php");
    exit();
}

$result = $model->getAll();

require __DIR__ . "/../views/admin-users.php";

?>
