<?php

// Server-side validation used by several controllers.
// name / contact return array(cleanValue, errorMessage). Empty error = OK.
class Validator
{
    public static function name($name)
    {
        $name = trim($name);

        if ($name == "") {
            return array($name, "Enter Name");
        }

        if (!preg_match("/^[A-Za-z][A-Za-z .'-]{1,49}$/", $name)) {
            return array($name, "Name must be 2-50 letters (spaces, . ' - allowed)");
        }

        return array($name, "");
    }

    public static function contact($contact)
    {
        $contact = trim($contact);

        if ($contact == "") {
            return array($contact, "Enter Email or Phone Number");
        }

        if (strpos($contact, "@") !== false) {
            if (!filter_var($contact, FILTER_VALIDATE_EMAIL)) {
                return array($contact, "Enter a valid email address");
            }

            return array(strtolower($contact), "");
        }

        $phone = str_replace(array(" ", "-"), "", $contact);

        if (!preg_match("/^\+?[0-9]{7,15}$/", $phone)) {
            return array($contact, "Enter a valid phone number (7-15 digits)");
        }

        return array($phone, "");
    }

    public static function password($password)
    {
        if (empty($password)) {
            return "Enter Password";
        }

        if (strlen($password) < 8) {
            return "Password must be at least 8 characters";
        }

        if (!preg_match("/[A-Za-z]/", $password) || !preg_match("/[0-9]/", $password)) {
            return "Password must contain a letter and a number";
        }

        return "";
    }

    public static function weight($weight, $unit)
    {
        if ($weight == "") {
            return "Enter Weight";
        }

        if (!is_numeric($weight) || $weight <= 0) {
            return "Weight must be a positive number";
        }

        if ($unit != "kg" && $unit != "lb") {
            return "Choose a weight unit";
        }

        if (($unit == "kg" && $weight > 500) || ($unit == "lb" && $weight > 1100)) {
            return "Enter a realistic weight";
        }

        return "";
    }

    // search words: letters, numbers, spaces, comma, ' and -
    public static function keyword($text)
    {
        if (strlen($text) > 50) {
            return "Keyword is too long (50 characters max)";
        }

        if ($text != "" && !preg_match("/^[A-Za-z0-9 ,'-]+$/", $text)) {
            return "Keyword can contain only letters, numbers, spaces, commas, ' and -";
        }

        return "";
    }

    // food search filters
    public static function foodSearch($keyword, $category, $restaurant, $tags, $restaurantIds)
    {
        $error = self::keyword($keyword);

        if ($error == "" && $category != "" && !array_key_exists($category, Options::$categories)) {
            $error = "Invalid category";
        }

        if ($error == "" && $restaurant != "" && !in_array($restaurant, $restaurantIds)) {
            $error = "Invalid restaurant";
        }

        if ($error == "") {
            foreach ($tags as $t) {
                if (!in_array($t, Options::$dietTags)) {
                    $error = "Invalid dietary filter";
                }
            }
        }

        return $error;
    }

    // admin: restaurant form. returns an error message, empty = OK
    public static function restaurant($d)
    {
        if (!preg_match("/^[A-Za-z0-9][A-Za-z0-9 .,&'()-]{1,79}$/", $d["name"])) {
            return "Enter a restaurant name (2-80 characters)";
        }

        if ($d["location"] == "" || strlen($d["location"]) > 100) {
            return "Enter a location (100 characters max)";
        }

        if (!preg_match("/^\+?[0-9 -]{7,20}$/", $d["contact"])) {
            return "Enter a valid contact number";
        }

        if ($d["status"] != "active" && $d["status"] != "inactive") {
            return "Choose a status";
        }

        return "";
    }

    // admin: food form
    public static function food($d)
    {
        if (!preg_match("/^[A-Za-z0-9][A-Za-z0-9 .,&'()-]{1,79}$/", $d["name"])) {
            return "Enter a food name (2-80 characters)";
        }

        if (!array_key_exists($d["category"], Options::$categories)) {
            return "Choose a category";
        }

        if (!is_numeric($d["price"]) || $d["price"] <= 0 || $d["price"] > 100000) {
            return "Price must be a number between 1 and 100000";
        }

        if (!is_numeric($d["protein"]) || $d["protein"] < 0 || $d["protein"] > 500) {
            return "Protein must be a number between 0 and 500";
        }

        if (strlen($d["description"]) > 255) {
            return "Description is too long (255 characters max)";
        }

        if (strlen($d["ingredients"]) > 500) {
            return "Ingredient list is too long (500 characters max)";
        }

        if ($d["source"] == "" || strlen($d["source"]) > 100) {
            return "Enter the data source (100 characters max)";
        }

        return "";
    }
}
?>
