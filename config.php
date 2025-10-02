<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "user02";

$conn = new mysqli($host,$user, $password,$database);

if($conn->connect_error){
    die("Connection Failled: ".$conn->connect_error);
}

?>