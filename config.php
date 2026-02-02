<?php
$host = "localhost";
$user = "root";      
$password = "";          
$database = "users_db";


$conn = mysqli_connect("localhost", "root", "", "users_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


?>




