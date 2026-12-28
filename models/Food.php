<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/Options.php";

class Food
{
    private $conn;
    private $select = "SELECT f.*, r.name AS restaurant_name
                       FROM foods f JOIN restaurants r ON r.id=f.restaurant_id
                       WHERE r.status='active'";

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function search($keyword, $category, $restaurantId, $tags)
    {
        $sql = $this->select;

        if ($keyword != "") {
            $keyword = mysqli_real_escape_string($this->conn, $keyword);
            $sql = $sql . " AND (f.name LIKE '%$keyword%' OR f.ingredients LIKE '%$keyword%')";
        }

        if ($category != "") {
            $category = mysqli_real_escape_string($this->conn, $category);
            $sql = $sql . " AND f.category='$category'";
        }

        if ($restaurantId != "") {
            $restaurantId = (int)$restaurantId;
            $sql = $sql . " AND f.restaurant_id='$restaurantId'";
        }

        foreach ($tags as $t) {
            $t = mysqli_real_escape_string($this->conn, $t);
            $sql = $sql . " AND FIND_IN_SET('$t',f.tags)>0";
        }

        $sql = $sql . " ORDER BY f.name";

        return mysqli_query($this->conn, $sql);
    }

    public function findById($id)
    {
        $id = (int)$id;

        $result = mysqli_query($this->conn, $this->select . " AND f.id='$id'");

        return mysqli_fetch_assoc($result);
    }

    public function getByRestaurant($restaurantId)
    {
        $restaurantId = (int)$restaurantId;

        return mysqli_query($this->conn, $this->select . " AND f.restaurant_id='$restaurantId' ORDER BY f.name");
    }

    public function getAll()
    {
        return mysqli_query($this->conn, $this->select . " ORDER BY r.name, f.name");
    }

    // Compare one food with a profile.
    // returns array("verdict"=>safe|avoid|unknown, "reasons"=>[...], "matches"=>[[ingredient,allergen],...])
    public function check($food, $profile)
    {
        $result = array("verdict" => "safe", "reasons" => array(), "matches" => array());

        if (!$profile) {
            $result["verdict"] = "unknown";
            $result["reasons"][] = "No profile saved yet";
            return $result;
        }

        $ingredients = Options::toList(strtolower($food["ingredients"]));

        // missing ingredient data is never treated as allergen-free
        if (count($ingredients) == 0) {
            $result["verdict"] = "unknown";
            $result["reasons"][] = "Ingredient information is missing";
            return $result;
        }

        $userAllergies = Options::toList($profile["allergies"]);
        $userAvoid = Options::toList($profile["avoid"]);
        $found = array();

        foreach ($ingredients as $ingredient) {
            // plant "milks" and "butters" are not the allergen they sound like
            $text = str_replace(
                array("coconut milk", "almond milk", "soy milk", "oat milk", "peanut butter", "almond butter", "cocoa butter", "shea butter"),
                array("coconut", "almond", "soy", "oat", "peanut", "almond", "cocoa", "shea"),
                $ingredient
            );

            foreach ($userAllergies as $key) {
                if (!isset(Options::$aliases[$key])) {
                    continue;
                }

                foreach (Options::$aliases[$key] as $alias) {
                    if (preg_match("/\b" . preg_quote($alias, "/") . "s?\b/i", $text)) {
                        $result["matches"][] = array($ingredient, Options::$allergies[$key]);
                        $found[$key] = true;
                        break;
                    }
                }
            }

            foreach ($userAvoid as $item) {
                if ($item != "" && stripos($ingredient, $item) !== false) {
                    $result["matches"][] = array($ingredient, "Avoided: " . $item);
                    $result["reasons"][] = "contains " . $item . " (you avoid it)";
                }
            }
        }

        // allergens declared by the restaurant
        foreach (Options::toList($food["allergens"]) as $key) {
            if (in_array($key, $userAllergies) && !isset($found[$key])) {
                $result["matches"][] = array("Declared allergen tag", Options::$allergies[$key]);
                $found[$key] = true;
            }
        }

        foreach ($found as $key => $yes) {
            $result["reasons"][] = "contains " . strtolower(Options::$allergies[$key]);
        }

        // cross-contact
        foreach (Options::toList($food["may_contain"]) as $key) {
            if (in_array($key, $userAllergies)) {
                $result["reasons"][] = "may contain " . strtolower(Options::$allergies[$key]) . " (cross-contact)";
            }
        }

        // diet
        $tags = Options::toList($food["tags"]);

        if ($profile["diet"] == "vegetarian" && !in_array("vegetarian", $tags) && !in_array("vegan", $tags)) {
            $result["reasons"][] = "not vegetarian";
        } else if ($profile["diet"] == "vegan" && !in_array("vegan", $tags)) {
            $result["reasons"][] = "not vegan";
        } else if ($profile["diet"] == "halal" && !in_array("halal", $tags) && !in_array("vegetarian", $tags) && !in_array("vegan", $tags)) {
            $result["reasons"][] = "not halal";
        }

        if (count($result["reasons"]) > 0) {
            $result["verdict"] = "avoid";
        }

        return $result;
    }

    // ---------- admin (includes foods of inactive restaurants) ----------

    public function adminGetAll()
    {
        return mysqli_query($this->conn, "SELECT f.*, r.name AS restaurant_name
                                          FROM foods f JOIN restaurants r ON r.id=f.restaurant_id
                                          ORDER BY r.name, f.name");
    }

    public function adminFind($id)
    {
        $id = (int)$id;

        $result = mysqli_query($this->conn, "SELECT * FROM foods WHERE id='$id'");

        return mysqli_fetch_assoc($result);
    }

    public function nameExists($name, $restaurantId, $exceptId = 0)
    {
        $name = mysqli_real_escape_string($this->conn, $name);
        $restaurantId = (int)$restaurantId;
        $exceptId = (int)$exceptId;

        $result = mysqli_query($this->conn, "SELECT id FROM foods WHERE name='$name'
                                             AND restaurant_id='$restaurantId' AND id<>'$exceptId'");

        return mysqli_num_rows($result) > 0;
    }

    // $id = 0 adds a new row, otherwise updates that row
    public function save($id, $data)
    {
        $id = (int)$id;
        $set = array();

        $columns = array("restaurant_id", "name", "category", "price", "protein", "description",
                         "ingredients", "allergens", "may_contain", "tags", "available", "source");

        foreach ($columns as $column) {
            $set[] = $column . "='" . mysqli_real_escape_string($this->conn, $data[$column]) . "'";
        }

        $set[] = "updated_at=NOW()";
        $set = implode(",", $set);

        if ($id == 0) {
            return mysqli_query($this->conn, "INSERT INTO foods SET $set");
        }

        return mysqli_query($this->conn, "UPDATE foods SET $set WHERE id='$id'");
    }

    // a food that users have logged is kept, so their protein history stays correct
    public function delete($id)
    {
        $id = (int)$id;

        $result = mysqli_query($this->conn, "SELECT id FROM protein_log WHERE food_id='$id' LIMIT 1");

        if (mysqli_num_rows($result) > 0) {
            return false;
        }

        return mysqli_query($this->conn, "DELETE FROM foods WHERE id='$id'");
    }
}
?>
