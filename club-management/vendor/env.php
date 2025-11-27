<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "club_management";

$connect = mysqli_connect($host, $user, $password, $dbname);
if (!$connect) {
    throw new Exception(mysqli_connect_error());
}
