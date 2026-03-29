<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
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
    font-size: 25px;
    margin: 5px 0 0;
}




* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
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

/* Paragraph */
.text-section p {
    font-size: 18px;
    color: black;
    line-height: 1.8;
    text-align: justify; /* Align the paragraph text to the left and right */
    text-justify: inter-word; 
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .text-section h2 {
        font-size: 24px; /* Smaller font size for mobile screens */
    }

    .text-section p {
        font-size: 14px; /* Adjust paragraph font size */
    }
}

@media (max-width: 480px) {
    .text-section {
        padding: 10px; /* Smaller padding for very small screens */
    }

    .text-section h2 {
        font-size: 20px;
    }

    .text-section p {
        font-size: 15px;
    }
}


/* Basic Centering */
.text-center {
    text-align: center;
}

/* Custom Title for h1 */
.custom-title {
    font-size: 3rem; /* Adjust size for larger screens */
    font-weight: bold;
    margin-bottom: 20px; /* Add some space below the title */
}

/* Custom Subtitle for h3 */
.custom-subtitle {
    font-size: 1.75rem; /* Slightly smaller for the subtitle */
    color: #555; /* A subtle color for the subtitle */
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .custom-title {
        font-size: 2.5rem; /* Smaller title on smaller screens */
    }

    .custom-subtitle {
        font-size: 1.25rem; /* Smaller subtitle on smaller screens */
    }
}

@media (max-width: 480px) {
    .custom-title {
        font-size: 2rem; /* Even smaller on very small screens */
    }

    .custom-subtitle {
        font-size: 1rem; /* Adjust subtitle further on very small screens */
    }
}



/* General Styling for h2 */
h2 {
    font-size: 32px; /* Set font size for the heading */
    color: blue; /* Set color to blue */
    text-align: center; /* Center the heading text */
    margin-bottom: 20px; /* Add space below the heading */
}

/* Styling for unordered list */
ul.features-list {
    list-style-type: disc; /* Use disk (circle) as the bullet points */
    margin: 0 auto; /* Center the list horizontally */
    padding-left: 20px; /* Add padding on the left for bullets */
    max-width: 800px; /* Limit the width of the list */
}

/* Styling for each list item */
ul.features-list li {
    font-size: 20px; /* Set font size for list items */
    color: black; /* Set text color to dark gray */
    line-height: 1.6; /* Adjust line height for spacing between items */
    margin-bottom: 10px; /* Add space between list items */
}

    </style>
</head>
<body>
    
<?php include '..//pages/pagenvbar.php'; ?>
<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/join-alliance_1920x700.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>About Us</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>
<section class="text-section">
        <h2>About Us</h2>
        <p><b>Our Company,Visit Sri Lanka & SL Travels[PVT]LTD,</b> has created a website for the convenience of you, the travelers. you can find all the information you need  here. Our Company, our staff , will work with you fro the moments you arrive in this county. and although there are many travele agencies in  this country,  we are proud to remind you that our agency will provid you with a very high quality service under easy payments.This is your one stop travel shop to find and book the best travel packages Sri Lanka has to offer. Choose a Tour Package or create one of your own and leave the rest to us. Contact us now and get one step closer to your dream Sri Lanka Tour today.
             Our goal is to provide a unique, unforgettable travel experience that reflects the traveller’s true desires and interests and perform this service with professionalism, creativity and knowledge. We want our clients to experience the real Sri Lanka, rather than see it.</p>
    </section>


    <h2>Why choose us?</h2>
<ul class="features-list">
    <li>Over 10 years of experience in the tourism industry</li>
    <li>Team of experts in the travel industry</li>
    <li>Specialized team of tour guides</li>
    <li>24 hours emergency contact number</li>
    <li>Professional and personal approach</li>
</ul>

   
<div class="container">
    <div class="text-center">
        <h1 class="custom-title">Travel Guide</h1>
        <h3 class="custom-subtitle">Meet Our Guide</h3>
        <p> <b> you will receive advice from our agency's travel agent for every trip.</b></p>
    </div>
</div>

<?php include '..//pages/footerbar.php'; ?>

</body>
</html>