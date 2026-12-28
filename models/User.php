<?php

require_once __DIR__ . "/db.php";

class User
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findByContact($contact)
    {
        $contact = mysqli_real_escape_string($this->conn, $contact);

        $sql = "SELECT * FROM users WHERE contact='$contact'";

        $result = mysqli_query($this->conn, $sql);

        return mysqli_fetch_assoc($result);
    }

    public function register($fullName, $contact, $password)
    {
        $fullName = mysqli_real_escape_string($this->conn, $fullName);
        $contact = mysqli_real_escape_string($this->conn, $contact);
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(full_name,contact,password) VALUES('$fullName','$contact','$hash')";

        return mysqli_query($this->conn, $sql);
    }

    // returns the user row, or null when the contact/password is wrong
    public function login($contact, $password)
    {
        $row = $this->findByContact($contact);

        if ($row && password_verify($password, $row["password"])) {
            return $row;
        }

        return null;
    }

    // the name must match the account, and admin passwords cannot be reset here
    public function resetPassword($contact, $fullName, $password)
    {
        $row = $this->findByContact($contact);

        if (!$row || $row["role"] == "admin" || strcasecmp($row["full_name"], $fullName) != 0) {
            return false;
        }

        $id = (int)$row["id"];
        $hash = password_hash($password, PASSWORD_DEFAULT);

        return mysqli_query($this->conn, "UPDATE users SET password='$hash' WHERE id='$id'");
    }

    public function findById($id)
    {
        $id = (int)$id;

        $result = mysqli_query($this->conn, "SELECT * FROM users WHERE id='$id'");

        return mysqli_fetch_assoc($result);
    }

    // ---------- admin ----------

    public function getAll()
    {
        return mysqli_query($this->conn, "SELECT id, full_name, contact, role FROM users ORDER BY full_name");
    }

    // admins cannot be deleted from the website
    public function delete($id)
    {
        $id = (int)$id;
        $row = $this->findById($id);

        if (!$row || $row["role"] == "admin") {
            return false;
        }

        mysqli_query($this->conn, "DELETE FROM protein_log WHERE user_id='$id'");
        mysqli_query($this->conn, "DELETE FROM profiles WHERE user_id='$id'");

        return mysqli_query($this->conn, "DELETE FROM users WHERE id='$id'");
    }
}
?>
