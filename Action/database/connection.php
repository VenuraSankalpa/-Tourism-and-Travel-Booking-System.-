<?php




$hostName = 'localhost';
$databaseUserName = 'root';
$databasePassword = '';
$databaseName = 'register_db';

$connection = new mysqli($hostName, $databaseUserName, $databasePassword, $databaseName);

if($connection->connect_error){
    die('Connection failed: ' . $connection->connect_error);
}

















?>