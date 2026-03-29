<?php

include "./database/connection.php";
global $connection;

$hostName = 'localhost';
$databaseUserName = 'root';
$databasePassword = '';
$databaseName = 'register_db';

$connection = new mysqli($hostName, $databaseUserName, $databasePassword, $databaseName);

if($connection->connect_error){
    die('Connection failed: ' . $connection->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = isset($_POST['Full_Name']) ? htmlspecialchars($_POST['Full_Name']) : '';
    $emailAddress = isset($_POST['Email_Address']) ? htmlspecialchars($_POST['Email_Address']) : '';
    $password = isset($_POST['Password']) ? htmlspecialchars($_POST['Password']) : '';
    $birthDay = isset($_POST['Birth_Date']) ? htmlspecialchars($_POST['Birth_Date']) : '';
    $gender = isset($_POST['Gender']) ? htmlspecialchars($_POST['Gender']) : '';

    if (empty($fullName) || empty($emailAddress) || empty($password) || empty($birthDay) || empty($gender)) {
        echo "All fields are required";
        return; 
    }

    if (filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
        
        $selectQuery = $connection->prepare ('SELECT id FROM users WHERE email_address = ? AND full_name = ?');
        $selectQuery->bind_param('ss', $emailAddress, $fullName);
        $selectQuery->execute();
        $selectQuery->store_result();

        if ($selectQuery->num_rows === 0) {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
             
            $insertQuery = $connection->prepare('INSERT INTO users (full_name, email_address, user_password, birth_day, gender) VALUES (?, ?, ?, ?, ?)');
            $insertQuery->bind_param('sssss', $fullName, $emailAddress, $hashedPassword, $birthDay, $gender);

            if ($insertQuery->execute()) {
                echo "User registered successfully";
            } else {
                echo "Error: " . $insertQuery->error;
            }
            $insertQuery->close();


        } else {
            echo "User already exists in the system";
        }

        $selectQuery->close();
        
    } else {
        echo "Invalid email format";
    }
 } else {
    echo "Invalid request method";
}

$connection->close();

?>