<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "alex_customers";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Database Connection Failed");
}

?>
