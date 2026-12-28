<?php

require_once __DIR__ . "/db.php";

class Restaurant
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // active restaurants, optionally filtered by name or location
    public function getAll($search = "")
    {
        $sql = "SELECT * FROM restaurants WHERE status='active'";

        if ($search != "") {
            $search = mysqli_real_escape_string($this->conn, $search);
            $sql = $sql . " AND (name LIKE '%$search%' OR location LIKE '%$search%')";
        }

        $sql = $sql . " ORDER BY name";

        return mysqli_query($this->conn, $sql);
    }

    public function findById($id)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM restaurants WHERE id='$id' AND status='active'";

        $result = mysqli_query($this->conn, $sql);

        return mysqli_fetch_assoc($result);
    }

    // ---------- admin (includes inactive restaurants) ----------

    public function adminGetAll()
    {
        return mysqli_query($this->conn, "SELECT r.*, (SELECT COUNT(*) FROM foods f WHERE f.restaurant_id=r.id) AS food_count
                                          FROM restaurants r ORDER BY r.name");
    }

    public function adminFind($id)
    {
        $id = (int)$id;

        $result = mysqli_query($this->conn, "SELECT * FROM restaurants WHERE id='$id'");

        return mysqli_fetch_assoc($result);
    }

    public function nameExists($name, $exceptId = 0)
    {
        $name = mysqli_real_escape_string($this->conn, $name);
        $exceptId = (int)$exceptId;

        $result = mysqli_query($this->conn, "SELECT id FROM restaurants WHERE name='$name' AND id<>'$exceptId'");

        return mysqli_num_rows($result) > 0;
    }

    // $id = 0 adds a new row, otherwise updates that row
    public function save($id, $data)
    {
        $id = (int)$id;
        $set = array();

        foreach (array("name", "location", "contact", "status") as $column) {
            $set[] = $column . "='" . mysqli_real_escape_string($this->conn, $data[$column]) . "'";
        }

        $set = implode(",", $set);

        if ($id == 0) {
            return mysqli_query($this->conn, "INSERT INTO restaurants SET $set");
        }

        return mysqli_query($this->conn, "UPDATE restaurants SET $set WHERE id='$id'");
    }

    // only an empty restaurant can be deleted
    public function delete($id)
    {
        $id = (int)$id;

        $result = mysqli_query($this->conn, "SELECT id FROM foods WHERE restaurant_id='$id' LIMIT 1");

        if (mysqli_num_rows($result) > 0) {
            return false;
        }

        return mysqli_query($this->conn, "DELETE FROM restaurants WHERE id='$id'");
    }
}
?>
