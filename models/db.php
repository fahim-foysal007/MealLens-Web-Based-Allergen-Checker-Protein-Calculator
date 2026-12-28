<?php

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect("localhost","root","","meallens");

if(!$conn)
{
    die("Connection Failed");
}

//   Server     Username Password Database

?>
