<?php

$servername="localhost";
$username="root";
$password="";
$dbname="ethio_foods";
$admin_register="registered_admin";
$Food_Drink="Food_Drink";

$conn = new mysqli($servername,$username,$password);

if($conn-> connect_error) {
    die("Connection failed." .$conn->connect_error);
}

else {
    $create_db = "create database if not exists $dbname;";

    if($conn->query($create_db) === TRUE) {
       
    }

    else {
        echo "Error occurring while creating database: " .$conn->error ; 
    }
}

?>
