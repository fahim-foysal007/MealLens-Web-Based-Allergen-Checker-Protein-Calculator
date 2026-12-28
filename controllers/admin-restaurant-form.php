<?php

session_start();

require_once __DIR__ . "/../models/Auth.php";
require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Options.php";
require_once __DIR__ . "/../models/Validator.php";

Auth::requireAdmin($conn);

$model = new Restaurant($conn);

// no id = add, with id = edit
$id = (int)($_GET["id"] ?? 0);

$data = array("name" => "", "location" => "", "contact" => "", "status" => "active");
$error = "";

if ($id != 0) {
    $data = $model->adminFind($id);

    if (!$data) {
        Auth::flash("Restaurant not found.", false);
        header("Location: admin-restaurants.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    Auth::checkToken();

    foreach (array("name", "location", "contact", "status") as $field) {
        $data[$field] = trim((string)($_POST[$field] ?? ""));
    }

    $error = Validator::restaurant($data);

    if ($error == "" && $model->nameExists($data["name"], $id)) {
        $error = "A restaurant with this name already exists";
    }

    if ($error == "") {
        if ($model->save($id, $data)) {
            Auth::flash($id == 0 ? "Restaurant added." : "Restaurant updated.");
            header("Location: admin-restaurants.php");
            exit();
        }

        $error = "Could not save the restaurant";
    }
}

require __DIR__ . "/../views/admin-restaurant-form.php";

?>
