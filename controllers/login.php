<?php

session_start();

require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Validator.php";

if (isset($_SESSION["id"])) {
    header("Location: " . (($_SESSION["role"] ?? "") == "admin" ? "admin.php" : "profile.php"));
    exit();
}

$loginContact = "";
$loginPassword = "";
$loginError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $loginPassword = $_POST["loginPassword"] ?? "";

    list($loginContact, $loginError) = Validator::contact($_POST["loginContact"] ?? "");

    if ($loginError == "" && empty($loginPassword)) {
        $loginError = "Enter Password";
    }

    if ($loginError == "") {

        $user = new User($conn);
        $row = $user->login($loginContact, $loginPassword);

        if ($row) {
            session_regenerate_id(true);

            $_SESSION["id"] = $row["id"];
            $_SESSION["fullName"] = $row["full_name"];
            $_SESSION["contact"] = $row["contact"];
            $_SESSION["role"] = $row["role"] ?? "user";

            header("Location: " . ($_SESSION["role"] == "admin" ? "admin.php" : "profile.php"));
            exit();
        } else {
            $loginError = "Invalid Email/Phone or Password";
        }
    }
}

require __DIR__ . "/../views/login.php";

?>
