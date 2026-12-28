<?php

require_once __DIR__ . "/db.php";

class ProteinLog
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function add($uid, $foodId)
    {
        $uid = (int)$uid;
        $foodId = (int)$foodId;

        $sql = "INSERT INTO protein_log(user_id,food_id,log_date) VALUES('$uid','$foodId',CURDATE())";

        return mysqli_query($this->conn, $sql);
    }

    public function today($uid)
    {
        $uid = (int)$uid;

        $sql = "SELECT l.id, f.name, f.protein
                FROM protein_log l JOIN foods f ON f.id=l.food_id
                WHERE l.user_id='$uid' AND l.log_date=CURDATE()
                ORDER BY l.id";

        return mysqli_query($this->conn, $sql);
    }

    public function remove($uid, $logId)
    {
        $uid = (int)$uid;
        $logId = (int)$logId;

        $sql = "DELETE FROM protein_log WHERE id='$logId' AND user_id='$uid'";

        return mysqli_query($this->conn, $sql);
    }
}
?>
