<?php

session_start();

require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/Validator.php";

$fullName = "";
$contact = "";
$password = "";
$confirmPassword = "";

$nameError = "";
$contactError = "";
$passwordError = "";
$confirmError = "";
$message = "";
$messageColor = "red";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    list($fullName, $nameError) = Validator::name($_POST["fullName"] ?? "");
    list($contact, $contactError) = Validator::contact($_POST["contact"] ?? "");

    $passwordError = Validator::password($password);

    if (empty($confirmPassword)) {
        $confirmError = "Confirm your password";
    } else if ($password !== $confirmPassword) {
        $confirmError = "Passwords do not match";
    }

    if ($nameError == "" && $contactError == "" && $passwordError == "" && $confirmError == "") {

        $user = new User($conn);

        if ($user->findByContact($contact)) {
            $contactError = "This email or phone is already registered";
        } else {
            if ($user->register($fullName, $contact, $password)) {
                $message = "Account created successfully. You can sign in now.";
                $messageColor = "green";

                $fullName = "";
                $contact = "";
            } else {
                $message = "Registration Failed";
            }
        }
    }
}

require __DIR__ . "/../views/register.php";

?>
