<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Booking Form</title>
    <style>
        

.image-with-background {
    position: relative;
    display: inline-block;
    width: 1385px; 
    height: 600px; 
    overflow: hidden;
    border-radius: 10px; 
}


.image-with-background img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}


.image-with-background .background-overlay {
    position: absolute;
    top: 50%; 
    left: 0;
    width: 100%;
    height: 50%; 
    background-color: rgba(0, 0, 0, 0.1); 
    z-index: 1; 
}

.image-with-background .text-overlay {
    position: absolute;
    bottom: 10%; 
    left: 10%;
    z-index: 2; 
    color: white;
    text-align: left;
}

.image-with-background .text-overlay h3 {
    font-size: 18px;
    margin: 0;
}

.image-with-background .text-overlay p {
    font-size: 14px;
    margin: 5px 0 0;
}

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
            color: #333;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            margin: auto;
        }
        h1 {
            color: #0056b3;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            background-color: #0056b3;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #003f8a;
        }
    </style>
</head>
<body>

<?php include '..//pages/pagenvbar.php'; ?>

<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/backpacking-group_1920x700.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Booking Your Trip</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div> 

<h1>Tour Booking Form</h1>
<form action="http://localhost/myprojecttourisum/common/pages/bookingconnection.php" method="POST">
    <label for="full-name">Full Name</label>
    <input type="text" id="full-name" name="full-name" placeholder="Enter your full name" required>

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" placeholder="Enter your email address" required>

    <label for="mobile">Mobile Number</label>
    <input type="tel" id="mobile" name="mobile" placeholder="Enter your mobile number" required>

    <label for="country">Country</label>
    <input type="text" id="country" name="country" placeholder="Enter your country" required>

    <label for="accommodation">What kind of accommodation pleases you?</label>
    <select id="accommodation" name="accommodation" required>
        <option value="" disabled selected>Select accommodation type</option>
        <option value="budget-guest-house">Budget Guest House</option>
        <option value="2-3-star-hotel">2-3 Star Hotel</option>
        <option value="4-5-star-hotel">4-5 Star Hotel</option>
    </select>

    <label for="guests">Number of Guests</label>
    <input type="number" id="guests" name="guests" placeholder="Enter number of guests" min="1" required>

    <label for="package-type">Tour Package Type</label>
    <select id="package-type" name="package-type" required>
        <option value="" disabled selected>Select a package</option>
        <option value="package1">Package 1</option>
        <option value="package2">Package 2</option>
        <option value="package3">Package 3</option>
        <option value="package4">Package 4</option>
    </select>

    <button type="submit">Submit Booking</button>
</form>
<?php include '..//pages/footerbar.php'; ?>
</body>
</html>
