<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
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
            color: #e74c3c;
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
            background-color: #e74c3c;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
<?php include '..//pages/pagenvbar.php'; ?>

<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/5-Awesome-group-activities-in-Ella_1920x700.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Payment</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>
<h1>Payment Form</h1>
<form action="http://localhost/myprojecttourisum/common/pages/paymenyconnection.php" method="POST">
    <label for="full-name">Full Name</label>
    <input type="text" id="full-name" name="full_name" placeholder="Enter your full name" required>
    
    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" placeholder="Enter your email address" required>

    <label for="amount">Payment Amount</label>
   <input type="number" id="amount" name="amount" placeholder="Enter amount (e.g., $1000)" required >


    <label for="package-type">Tour Package Type</label>
    <select id="package-type" name="package_type" required>
        <option value="" disabled selected>Select a package</option>
        <option value="package1">Package 1</option>
        <option value="package2">Package 2</option>
        <option value="package3">Package 3</option>
        <option value="package4">Package 4</option>
    </select>

    <label for="payment-method">Payment Method</label>
    <select id="payment-method" name="payment_method" required>
        <option value="" disabled selected>Select a payment method</option>
        <option value="credit-card">Credit Card</option>
        <option value="bank-transfer">Bank Transfer</option>
    </select>

    <label for="card-number">Card Number</label>
    <input type="text" id="card-number" name="card_number" placeholder="Enter your card number" required>

    <label for="expiry-date">Expiry Date</label>
    <input type="date" id="expiry-date" name="expiry_date" required>

    <label for="cvv">CVV</label>
    <input type="number" id="cvv" name="cvv" placeholder="Enter CVV (3 digits)" required>

    <button type="submit">Submit Payment</button>
</form>
<?php include '..//pages/footerbar.php'; ?>
</body>
</html>
