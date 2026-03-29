<?php
// Database connection settings
$host = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "register_db"; 

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to check for duplicates
function checkDuplicateBooking($email, $mobile, $conn) {
    $sql = "SELECT * FROM booking WHERE email = ? OR mobile = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $mobile);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

// Insert booking data into database if no duplicates found
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full-name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $country = $_POST['country'];
    $accommodation = $_POST['accommodation'];
    $guests = $_POST['guests'];
    $package_type = $_POST['package-type'];

    // Check for duplicate bookings based on email or mobile number
    if (checkDuplicateBooking($email, $mobile, $conn)) {
        echo "<script>alert('Booking with this email or mobile already exists.');</script>";
    } else {
        // Insert the data into the database
        $sql = "INSERT INTO booking (full_name, email, mobile, country, accommodation, guests, package_type) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssis", $full_name, $email, $mobile, $country, $accommodation, $guests, $package_type);

        if ($stmt->execute()) {
            echo "<script>alert('Booking successful!');</script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }
    }
}
?>
