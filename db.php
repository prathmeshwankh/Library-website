<?php

$servername = "127.0.0.1";
$username = "root";
$password = "";
$database = "library_db";
$port = 3307; // 🔥 VERY IMPORTANT

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>