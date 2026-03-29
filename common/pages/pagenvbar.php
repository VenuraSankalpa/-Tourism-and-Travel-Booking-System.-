<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homenavbar</title>
    <style>
 body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      overflow-x: hidden;
    }

    
    .navigation {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 2;
      background-color: rgba(0, 0, 0, 0.7); 
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 10px; 
      height: 80px; 
    }

    .navigation a {
      text-decoration: none;
      color: white;
      margin: 0 15px;
      font-size: 16px;
      font-weight: bold;
    }

    .navigation a:hover {
      text-decoration: underline;
    }

    
    .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: rgba(0, 0, 0, 0.9);
      min-width: 150px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      z-index: 3;
    }

    .dropdown-content a {
      color: white;
      padding: 10px;
      text-decoration: none;
      display: block;
    }

    .dropdown-content a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }




   </style>
</head>
<body>


<div class="navigation">
    <div class="logo"><a href="#">Visit Sri Lanka</a></div>
    <div class="nav-links">
      <a href="../pages/profile.php">Home</a>
      <a href="//localhost/myprojecttourisum/common/pages/about.php">About</a>
      <a href="//localhost/myprojecttourisum/common/pages/service.php">Service</a>
      <div class="dropdown">
        <a href="//localhost/myprojecttourisum/common/pages/package.php">Packages</a>
        <div class="dropdown-content">
        <a href="http://localhost/myprojecttourisum/common/pages/bookingcancel.php">Cancel Booking</a>
          <a href="http://localhost/myprojecttourisum/common/pages/payment.php">Payment</a>
          <a href="//localhost/myprojecttourisum/common/pages/gallary.php">Gallery</a>
          <a href="//localhost/myprojecttourisum/common/pages/feedback.php">Feedback</a>
        </div>
      </div>
     
      <a href="login.php">Logout</a>
    </div>
  </div>


 
       
</body>
</html>