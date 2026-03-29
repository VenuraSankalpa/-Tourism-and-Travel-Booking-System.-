<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages</title>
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
    background-color: #f9f9f9;
    margin: 0;
    padding: 0;
}

/* Section Styling */
.text-section {
    text-align: center; /* Center text alignment */
    padding: 20px; /* Padding around the section */
    max-width: 800px; /* Maximum width for the content */
    margin: 20px auto; /* Center horizontally using auto margins */
    color: #333;
}

/* Title */
.text-section h2 {
    font-size: 32px;
    color: #0073e6;
    margin-bottom: 10px;
}

/* Packages Section */
.packages-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    padding: 40px 20px;
    background-color: #f9fafb;
}

.package-card {
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    width: 300px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.package-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
}

.package-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-bottom: 1px solid #ddd;
}

.card-content {
    padding: 15px;
    text-align: center;
}

.card-content h3 {
    font-size: 1.5rem;
    color: #003580;
    margin-bottom: 10px;
}

.card-content p {
    font-size: 1rem;
    color: #666;
    margin: 5px 0;
}

.package-price {
    font-size: 1.25rem;
    font-weight: bold;
    color: #e63946;
    margin: 15px 0;
}

.card-buttons {
    margin-top: 10px;
    display: flex;
    justify-content: center;
    gap: 10px;
}

.card-buttons .btn {
    display: inline-block;
    padding: 10px 20px;
    font-size: 1rem;
    color: #ffffff;
    background: #0078d4;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s ease;
}

.card-buttons .btn:hover {
    background: #005bb5;
}

    </style>
</head>
<body>
    


<?php include '..//pages/pagenvbar.php'; ?>

<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/1920x700-3.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Our Packages</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>
<section class="text-section">
<h2>Packages</h2>
</section>

>

    <!-- Packages Section -->
    <div class="packages-container">
        <!-- Package 1 -->
        <div class="package-card">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/sigiriya-LSL_Cropped_500x520.jpg" alt="Package 1">
            <div class="card-content">
                <h3>Package 1</h3>
                <p>5 Days | 4 Nights</p>
                <p>Colombo,Anurdhapura,Trinkomalee, Sigiriya, Polonnaruwa</p>
                <p class="package-price">$250</p>
                <div class="card-buttons">
                    <a href="http://localhost/myprojecttourisum/common/pages/p1details.php" class="btn">Details</a>
                    <a href="http://localhost/myprojecttourisum/common/pages/booking.php" class="btn">Book Now</a>
                </div>
            </div>
        </div>

        <!-- Package 2 -->
        <div class="package-card">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/rsz_shutterstock_209240473-1.jpg" alt="Package 2">
            <div class="card-content">
                <h3>Package 2</h3>
                <p>7 Days | 6 Nights</p>
                <p> Colombo,Galle, Bentota,Hikkaduwa,Mirissa,Waligama,Mathara</p>
                <p class="package-price">$400</p>
                <div class="card-buttons">
                    <a href="http://localhost/myprojecttourisum/common/pages/p2details.php" class="btn">Details</a>
                    <a href="http://localhost/myprojecttourisum/common/pages/booking.php" class="btn">Book Now</a>
                </div>
            </div>
        </div>

        <!-- Package 3 -->
        <div class="package-card">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/ROMANTIC-STROLLS-AROUND-THE-ISLAND_800x520.jpg" alt="Package 3">
            <div class="card-content">
                <h3>Package 3</h3>
                <p>6 Days | 5 Nights</p>
                <p>Kandy, Ella, Nuwara Eliya,Badulla,Peradeniya</p>
                <p class="package-price">$300</p>
                <div class="card-buttons">
                    <a href="http://localhost/myprojecttourisum/common/pages/p3details.php" class="btn">Details</a>
                    <a href="http://localhost/myprojecttourisum/common/pages/booking.php" class="btn">Book Now</a>
                </div>
            </div>
        </div>
        <div class="package-card">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LSL_B2_Main-landing-page_500x520-2.jpg" alt="Package 4">
            <div class="card-content">
                <h3>Package 4</h3>
                <p>7 Days | 6 Nights</p>
                <p> Colombo,Kalpitiya,Hikkaduwa,Mirissa,Waligama,Katharagama,Mathara,Arugambe,Yala National Park,</p>
                <p class="package-price">$400</p>
                <div class="card-buttons">
                    <a href="http://localhost/myprojecttourisum/common/pages/p4details.php" class="btn">Details</a>
                    <a href="http://localhost/myprojecttourisum/common/pages/booking.php" class="btn">Book Now</a>
                </div>
            </div>
        </div>

    </div>
    <?php include '..//pages/footerbar.php'; ?>
</body>
</html>