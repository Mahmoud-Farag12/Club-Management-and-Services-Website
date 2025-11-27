<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "club_management";


try {
    $connect = mysqli_connect($host, $user, $password, $dbname);
} catch(Exception $e){
    echo $e ->getMessage();
}
