<?php
$servername = "localhost";
$username = "root";
$password = ''; // wrapped in single quotes to avoid PHP variable parsing
$database = "kyrol_tix";
$port = 3366; // your custom MySQL port

// connection
$conn = mysqli_connect($servername, $username, $password, $database, $port);

if (!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
