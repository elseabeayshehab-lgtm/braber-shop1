<?php
$severname = "localhost";
$username = "root";
$password = "";
$dbname = "user_system";

// Create connection
$conn = new mysql($severname, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " .$conn->connect_error);
}
?>