<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "register_db"; 

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ""; // Initialize the message variable

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_cancel'])) {
    // Get the form data
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $package_type = $_POST['package_type']; 
    $cancel_reason = $_POST['cancel_reason']; 

    
    $check_sql = "SELECT * FROM booking WHERE email = ? AND mobile = ? AND package_type = ?";
    if ($stmt = $conn->prepare($check_sql)) {
        $stmt->bind_param("sss", $email, $mobile, $package_type);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            
            $sql = "UPDATE booking SET status = 'cancelled', cancel_reason = ? WHERE email = ? AND mobile = ? AND package_type = ?";
            if ($update_stmt = $conn->prepare($sql)) {
                $update_stmt->bind_param("ssss", $cancel_reason, $email, $mobile, $package_type);

                if ($update_stmt->execute()) {
                    $message = "Your booking has been cancelled successfully.";
                } else {
                    $message = "Error: Unable to cancel your booking.";
                }
                $update_stmt->close();
            } else {
                $message = "Error: Unable to prepare the update query.";
            }
        } else {
            $message = "No matching booking found. Please check your details.";
        }
        $stmt->close();
    } else {
        $message = "Error: Unable to prepare the search query.";
    }
}

$conn->close();
?>

<!-- Display the message -->
<p><?php echo $message; ?></p>
