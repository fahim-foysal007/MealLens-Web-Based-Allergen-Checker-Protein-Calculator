<?php

require_once __DIR__ . "/User.php";

// Protects the admin pages. Call these after session_start().
class Auth
{
    // Stops the page unless the signed in user is an admin.
    // The role is read from the database every time, so removing admin rights works immediately.
    public static function requireAdmin($conn)
    {
        if (!isset($_SESSION["id"])) {
            header("Location: login.php");
            exit();
        }

        $userModel = new User($conn);
        $row = $userModel->findById($_SESSION["id"]);

        if (!$row || ($row["role"] ?? "") != "admin") {
            http_response_code(403);
            die("Access denied. This page is for administrators only. <a href=\"home.php\">Go home</a>");
        }

        if (empty($_SESSION["token"])) {
            $_SESSION["token"] = bin2hex(random_bytes(32));
        }
    }

    // Every admin form sends a secret token, so another website cannot submit it for the admin.
    public static function checkToken()
    {
        if (!hash_equals($_SESSION["token"] ?? "", (string)($_POST["token"] ?? ""))) {
            http_response_code(400);
            die("Invalid request. Go back, reload the page and try again.");
        }
    }

    // One-time message shown after a redirect.
    public static function flash($text, $ok = true)
    {
        $_SESSION["flash"] = array($text, $ok);
    }
}
?>
