<?php
$ServerName = "localhost";
$UserName = "root";
$Password = "";
$DataBaseName = "auth";

$connection = mysqli_connect($ServerName, $UserName, $Password, $DataBaseName);

$TableQuery = "CREATE TABLE IF NOT EXISTS register(
UserID INT PRIMARY KEY AUTO_INCREMENT,
UserName VARCHAR(50) NOT NULL,
UserEmail VARCHAR(50) UNIQUE,
UserPassword VARCHAR(50) NOT NULL,
UserRole VARCHAR(50) DEFAULT('user')
)";

$result = mysqli_query($connection, $TableQuery);

?>