<?php

session_start();

require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Validator.php";

if (isset($_SESSION["id"])) {
    header("Location: profile.php");
    exit();
}

$contact = "";
$fullName = "";
$contactError = "";
$nameError = "";
$passwordError = "";
$confirmError = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = trim($_POST["fullName"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    list($contact, $contactError) = Validator::contact($_POST["contact"] ?? "");

    if ($fullName == "") {
        $nameError = "Enter your full name";
    }

    $passwordError = Validator::password($password);

    if ($password !== $confirmPassword) {
        $confirmError = "Passwords do not match";
    }

    if ($contactError == "" && $nameError == "" && $passwordError == "" && $confirmError == "") {

        $user = new User($conn);

        if ($user->resetPassword($contact, $fullName, $password)) {
            $success = "Password changed. You can sign in now.";
            $contact = "";
            $fullName = "";
        } else {
            $contactError = "Those details do not match an account";
        }
    }
}

require __DIR__ . "/../views/forgot-password.php";

?>
