<?php

$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "register_db"; 


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $amount = $conn->real_escape_string($_POST['amount']);
    $package_type = $conn->real_escape_string($_POST['package_type']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $card_number = $conn->real_escape_string($_POST['card_number']);
    $expiry_date = $conn->real_escape_string($_POST['expiry_date']);
    $cvv = $conn->real_escape_string($_POST['cvv']);

    
    $sql = "INSERT INTO payment (full_name, email, amount, package_type, payment_method, card_number, expiry_date, cvv) 
            VALUES ('$full_name', '$email', '$amount', '$package_type', '$payment_method', '$card_number', '$expiry_date', '$cvv')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Payment successful! Thank you for booking with us.</h2>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


$conn->close();
?>
