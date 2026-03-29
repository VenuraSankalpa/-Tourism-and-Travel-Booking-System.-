<?php

$hostName = 'localhost';
$databaseUserName = 'root';
$databasePassword = '';
$databaseName = 'register_db';

// Create database connection
$connection = new mysqli($hostName, $databaseUserName, $databasePassword, $databaseName);

if ($connection->connect_error) {
    die('Connection failed: ' . $connection->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form values
    $uname = $_POST['uname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $msg_text = $_POST['msg'];
    $satisfy = $_POST['satisfy'];  // New field for satisfaction (Yes or No)

    // If message is empty, assign default value
    if (empty($msg_text)) {
        $msg_text = 'No message provided';
    }

    // Check if the email or phone number already exists
    $checkQuery = $connection->prepare("SELECT id FROM feedback WHERE email = ? OR phone = ?");
    $checkQuery->bind_param("ss", $email, $phone);
    $checkQuery->execute();
    $result = $checkQuery->get_result();

    if ($result->num_rows > 0) {
        // Duplicate found
        echo "Error: A feedback entry with the same email or phone already exists!";
    } else {
        // No duplicate, proceed with insertion
        $stmt = $connection->prepare("INSERT INTO feedback (uname, email, phone, msg_text, satisfy) VALUES (?, ?, ?, ?, ?)");
        if ($stmt === false) {
            die("Error preparing statement: " . $connection->error);
        }

        // Bind the form data to the query
        $stmt->bind_param("sssss", $uname, $email, $phone, $msg_text, $satisfy);

        if ($stmt->execute()) {
            echo "Feedback submitted successfully!";
        } else {
            echo "Error inserting data: " . $stmt->error;
        }

        $stmt->close();
    }

    $checkQuery->close();
    $connection->close();
} else {
    echo "No form data received!";
}

?>








