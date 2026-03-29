<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourism and Travel Booking System</title>
    <link rel="stylesheet" href="../../style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />
    <style>
      body::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  background-image: url("/myprojecttourisum/image2.jpg"); 
  background-position: center;
  background-size: cover;
  background-repeat: no-repeat;
  z-index: -1;
}

form {
  display: flex;
  flex-direction: column;
}
h2 {
  font-size: 2rem;
  margin-bottom: 20px;
  color: black;
}
      </style>
  </head>
  <body>
  <?php include '../../common/navbar.php';  ?>
    <form action="../../Action/registerAction.php" method="POST">
      <h2>Register</h2>
      <div class="form-group fullname">
        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="Full_Name" placeholder="Enter your full name">
      </div>
      <div class="form-group email">
        <label for="email">Email Address</label>
        <input type="text" id="email" name="Email_Address" placeholder="Enter your email address">
      </div>
      <div class="form-group password">
        <label for="password">Password</label>
        <input type="password" id="password" name="Password" placeholder="Enter your password">
        <i id="pass-toggle-btn" class="fa-solid fa-eye"></i>
      </div>
      <div class="form-group date">
        <label for="date">Birth Date</label>
        <input type="date" id="date" name="Birth_Date" placeholder="Select your date">
      </div>
      <div class="form-group gender">
        <label for="gender">Gender</label>
        <select id="gender" name="Gender">
          <option value="" selected disabled>Select your gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          
        </select>
      </div>
      <div class="form-group submit-btn">
        <input type="submit" value="Register">
      </div>
    </form>
    
  </body>
</html>
