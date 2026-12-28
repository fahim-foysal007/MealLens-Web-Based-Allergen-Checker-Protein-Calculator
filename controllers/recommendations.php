<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/Food.php";
require_once __DIR__ . "/../models/Profile.php";

$foodModel = new Food($conn);
$profileModel = new Profile($conn);

$profile = $profileModel->find($_SESSION["id"]);

$suitable = array();

if ($profile) {

    $result = $foodModel->getAll();

    while ($f = mysqli_fetch_assoc($result)) {

        if ($f["available"] != 1) {
            continue;
        }

        $c = $foodModel->check($f, $profile);

        if ($c["verdict"] == "safe") {
            $suitable[] = $f;
        }
    }

    // muscle gain / weight loss goals: highest protein first
    if ($profile["goal"] == "gain" || $profile["goal"] == "loss") {
        usort($suitable, function ($a, $b) {
            return $b["protein"] <=> $a["protein"];
        });
    }

    $suitable = array_slice($suitable, 0, 9);
}

require __DIR__ . "/../views/recommendations.php";

?>
