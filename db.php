
<?php

$host = "sql105.infinityfree.com";
$username = "if0_43799643";
$password = "YOUR_MYSQL_PASSWORD";
$database = "if0_43799643_registration";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Database connection failed: " .
        $conn->connect_error);
}

?>
