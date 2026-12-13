<?php

$servername="localhost";
$username="root";
$password="";
$dbname="ethio_foods";
$admin_register="registered_admin";

$conn = new mysqli($servername,$username,$password);

if($conn-> connect_error) {
    die("Connection failed." .$conn->connect_error);
}

else {
    $create_db = "create database if not exists $dbname;";

    if($conn->query($create_db) === TRUE) {
        echo "Database created successfully";
    }

    else {
        echo "Error occurring while creating database: " .$conn->error ; 
    }
}

$create_admin_register_table ="create table if not exists $dbname.$admin_register 
(First_Name varchar(15),Last_Name varchar(15),Email varchar(30),Phone varchar(15),New_Password varchar(8),Confirm_Password varchar(8));";

if($conn->query($create_admin_register_table)) {
    echo "Table created successfully";
}

else {
    echo "Error occuriing while creating admin register table" .$conn->error;
}

$conn->close();
?>
