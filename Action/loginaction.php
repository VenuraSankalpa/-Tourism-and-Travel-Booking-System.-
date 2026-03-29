<?php

include "./database/connection.php";
global $connection;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $emailAddress = isset($_POST['Email_Address']) ? htmlspecialchars($_POST['Email_Address']) : '';
    $password = isset($_POST['Password']) ? htmlspecialchars($_POST['Password']) : '';

    
    $selectQuery = $connection->prepare('SELECT id, full_name, user_password FROM users WHERE email_address = ?');

    
    if (!$selectQuery) {
        die('Query preparation failed: ' . $connection->error);
    }

    $selectQuery->bind_param('s', $emailAddress);
    $selectQuery->execute();
    $selectQuery->store_result();

    if ($selectQuery->num_rows > 0) {
        $selectQuery->bind_result($id, $fullName, $hashedpassword);
        $selectQuery->fetch();

        
        if (password_verify($password, $hashedpassword)) {
            
             header("Location: http://localhost/myprojecttourisum/common/pages/profile.php");

        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "User does not exist.";
    }

    
    $selectQuery->close();
} else {
    echo "Invalid request method.";
}

$connection->close();
?>
