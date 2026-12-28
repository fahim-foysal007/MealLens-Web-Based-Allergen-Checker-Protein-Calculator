<?php

session_start();

require_once __DIR__ . "/../models/Auth.php";
require_once __DIR__ . "/../models/Restaurant.php";
require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Options.php";
require_once __DIR__ . "/../models/Validator.php";

Auth::requireAdmin($conn);

$model = new Food($conn);

$restaurants = array();
$restaurantResult = (new Restaurant($conn))->adminGetAll();

while ($r = mysqli_fetch_assoc($restaurantResult)) {
    $restaurants[$r["id"]] = $r["name"];
}

// no id = add, with id = edit
$id = (int)($_GET["id"] ?? 0);

$textFields = array("restaurant_id", "name", "category", "price", "protein", "description", "ingredients", "source");
$listFields = array(
    "allergens"   => array_keys(Options::$allergies),
    "may_contain" => array_keys(Options::$allergies),
    "tags"        => Options::$dietTags
);

$data = array_fill_keys(array_merge($textFields, array_keys($listFields)), "");
$data["available"] = 1;
$error = "";

if ($id != 0) {
    $data = $model->adminFind($id);

    if (!$data) {
        Auth::flash("Food not found.", false);
        header("Location: admin-foods.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    Auth::checkToken();

    foreach ($textFields as $field) {
        $data[$field] = trim((string)($_POST[$field] ?? ""));
    }

    // checkboxes: keep only known values, saved as "a,b,c"
    foreach ($listFields as $field => $allowed) {
        $chosen = (array)($_POST[$field] ?? array());
        $data[$field] = implode(",", array_intersect($allowed, $chosen));
    }

    $data["available"] = isset($_POST["available"]) ? 1 : 0;

    if (!isset($restaurants[$data["restaurant_id"]])) {
        $error = "Choose a restaurant";
    } else {
        $error = Validator::food($data);
    }

    if ($error == "" && $model->nameExists($data["name"], $data["restaurant_id"], $id)) {
        $error = "This restaurant already has a food with that name";
    }

    if ($error == "") {
        if ($model->save($id, $data)) {
            Auth::flash($id == 0 ? "Food added." : "Food updated.");
            header("Location: admin-foods.php");
            exit();
        }

        $error = "Could not save the food";
    }
}

require __DIR__ . "/../views/admin-food-form.php";

?>
