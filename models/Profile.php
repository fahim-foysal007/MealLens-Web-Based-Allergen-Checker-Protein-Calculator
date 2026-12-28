<?php

require_once __DIR__ . "/db.php";

class Profile
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function find($uid)
    {
        $uid = (int)$uid;

        $sql = "SELECT * FROM profiles WHERE user_id='$uid'";

        $result = mysqli_query($this->conn, $sql);

        return mysqli_fetch_assoc($result);
    }

    public function savePersonal($uid, $name, $age, $height, $weight, $unit, $activity, $goal)
    {
        $uid = (int)$uid;
        $name = mysqli_real_escape_string($this->conn, $name);
        $ageSql = ($age == "") ? "NULL" : (int)$age;
        $heightSql = ($height == "") ? "NULL" : (int)$height;
        $weightSql = (float)$weight;

        $sql = "INSERT INTO profiles(user_id,name,age,height,weight,weight_unit,activity,goal)
                VALUES('$uid','$name',$ageSql,$heightSql,$weightSql,'$unit','$activity','$goal')
                ON DUPLICATE KEY UPDATE
                name='$name',
                age=$ageSql,
                height=$heightSql,
                weight=$weightSql,
                weight_unit='$unit',
                activity='$activity',
                goal='$goal'";

        return mysqli_query($this->conn, $sql);
    }

    public function saveDiet($uid, $allergies, $diet, $avoid, $severity)
    {
        $uid = (int)$uid;
        $allergyText = mysqli_real_escape_string($this->conn, implode(",", $allergies));
        $avoid = mysqli_real_escape_string($this->conn, strtolower($avoid));

        $sql = "INSERT INTO profiles(user_id,allergies,diet,avoid,severity)
                VALUES('$uid','$allergyText','$diet','$avoid','$severity')
                ON DUPLICATE KEY UPDATE
                allergies='$allergyText',
                diet='$diet',
                avoid='$avoid',
                severity='$severity'";

        return mysqli_query($this->conn, $sql);
    }

    public function clearDiet($uid)
    {
        $uid = (int)$uid;

        $sql = "UPDATE profiles
                SET allergies='', diet='none', avoid='', severity=''
                WHERE user_id='$uid'";

        return mysqli_query($this->conn, $sql);
    }
}
?>
