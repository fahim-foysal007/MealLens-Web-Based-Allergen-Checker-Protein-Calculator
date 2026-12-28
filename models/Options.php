<?php

// Fixed lists and rules shared by the whole site (no database needed).
class Options
{
    public static $allergies = array(
        "milk" => "Milk", "eggs" => "Eggs", "peanuts" => "Peanuts",
        "treenuts" => "Tree nuts", "fish" => "Fish", "shellfish" => "Shellfish",
        "wheat" => "Wheat / Gluten", "soy" => "Soy", "sesame" => "Sesame"
    );

    public static $diets = array(
        "none" => "No preference", "vegetarian" => "Vegetarian",
        "vegan" => "Vegan", "halal" => "Halal"
    );

    public static $activities = array(
        "sedentary" => "Sedentary", "light" => "Lightly Active",
        "moderate" => "Moderately Active", "very" => "Very Active"
    );

    public static $goals = array(
        "maintain" => "Maintain", "gain" => "Muscle Gain", "loss" => "Weight Loss"
    );

    public static $severities = array(
        "mild" => "Mild", "moderate" => "Moderate", "severe" => "Severe"
    );

    public static $categories = array(
        "rice" => "Rice dishes", "curry" => "Curries",
        "snack" => "Snacks", "soup" => "Soups and dal"
    );

    public static $dietTags = array("halal", "vegetarian", "vegan");

    // words that reveal an allergen inside an ingredient name
    public static $aliases = array(
        "milk" => array("milk", "yogurt", "yoghurt", "ghee", "butter", "cream", "cheese", "paneer", "curd"),
        "eggs" => array("egg", "mayonnaise"),
        "peanuts" => array("peanut"),
        "treenuts" => array("almond", "cashew", "walnut", "pistachio", "hazelnut"),
        "fish" => array("fish", "hilsa", "ilish", "tuna"),
        "shellfish" => array("shrimp", "prawn", "crab", "lobster"),
        "wheat" => array("wheat", "flour", "bread", "naan", "semolina", "noodle"),
        "soy" => array("soy", "tofu"),
        "sesame" => array("sesame", "tahini")
    );

    // grams of protein per kg of body weight
    public static $factors = array(
        "sedentary" => array("maintain" => 0.8, "gain" => 1.2, "loss" => 1.0),
        "light"     => array("maintain" => 1.0, "gain" => 1.4, "loss" => 1.2),
        "moderate"  => array("maintain" => 1.2, "gain" => 1.6, "loss" => 1.4),
        "very"      => array("maintain" => 1.4, "gain" => 1.8, "loss" => 1.6)
    );

    // "Chicken Biryani" -> "chicken-biryani"
    public static function slug($name)
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace("/[^a-z0-9]+/", "-", $slug);

        return trim($slug, "-");
    }

    // Web path of the picture for a food or a restaurant, e.g. ../images/foods/chicken-biryani.jpg
    // $type is "foods" or "restaurants". A real photo (jpg, png, webp) is used first,
    // then the ready-made .svg picture, then a general placeholder.
    public static function image($type, $name)
    {
        $slug = self::slug($name);
        $folder = dirname(__DIR__) . "/images/" . $type . "/";

        foreach (array("jpg", "jpeg", "png", "webp", "svg") as $ext) {
            if ($slug != "" && file_exists($folder . $slug . "." . $ext)) {
                return "../images/" . $type . "/" . $slug . "." . $ext;
            }
        }

        return "../images/placeholder-" . ($type == "foods" ? "food" : "restaurant") . ".svg";
    }

    // "a, b, c"  ->  array("a","b","c")
    public static function toList($text)
    {
        if (trim($text) == "") {
            return array();
        }

        return array_map("trim", explode(",", $text));
    }

    // returns array(grams, factor, kg)
    public static function proteinTarget($weight, $unit, $activity, $goal)
    {
        $kg = $weight;

        if ($unit == "lb") {
            $kg = $weight * 0.453592;
        }

        $factor = self::$factors[$activity][$goal];

        return array(round($kg * $factor), $factor, round($kg, 1));
    }
}
?>
