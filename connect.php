<?php

$DATABASE_HOST = 'localhost';
$DATABASE_USER = 'root';
$DATABASE_PASS = '';
$DATABASE_NAME = 'ranyadocz';

// Create a new MySQLi connection using an object-oriented approach
$con = new mysqli($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

// Check the connection
if ($con->connect_error) {
    exit('Failed to connect to MySQL: ' . $con->connect_error);
}
?>
