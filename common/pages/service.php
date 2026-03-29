<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>service</title>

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




/* Gallery Section Styling */
.gallery {
    padding: 60px 30px; /* More padding for better spacing */
    background-color: #f9f9f9; /* Subtle background contrast */
}

.gallery-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* More dynamic layout */
    gap: 30px; /* Increased spacing for better visuals */
    align-items: stretch; /* Ensures consistent alignment of items */
}

.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 15px; /* Smoother corner rounding */
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1); /* Enhanced shadow for better depth */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background: #fff; /* Ensure background color consistency */
    display: flex;
    flex-direction: column; /* Stack elements vertically */
}

.gallery-item img {
    width: 100%;
    height: 400px; /* Default height for the images */
    object-fit: cover; /* Ensure the image scales properly */
    transition: transform 0.4s ease;
    border-bottom: 2px solid #ddd; /* Optional: add a separator line */
}

.gallery-item-content {
    padding: 20px; /* Add padding for the text content */
    flex: 1; /* Ensures this area grows to fill the remaining space */
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
}

.gallery-item:hover img {
    transform: scale(1.1); /* Smooth zoom effect */
}

.gallery-item:hover {
    transform: translateY(-8px); /* More noticeable lift effect */
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); /* More prominent shadow */
}

/* Responsive Adjustments */
@media (max-width: 1024px) {
    .gallery {
        padding: 50px 20px; /* Adjust padding for medium screens */
    }

    .gallery-container {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); /* Adjust column size */
    }

    .gallery-item img {
        height: 180px; /* Slightly smaller image height for medium screens */
    }
}

@media (max-width: 768px) {
    .gallery {
        padding: 40px 15px; /* Reduce padding for smaller screens */
    }

    .gallery-container {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); /* Compact layout for tablets */
    }

    .gallery-item img {
        height: 160px; /* Adjusted height for tablet screens */
    }
}

@media (max-width: 480px) {
    .gallery {
        padding: 30px 10px; /* Minimal padding for mobile */
    }

    .gallery-container {
        grid-template-columns: 1fr; /* Single column layout for mobile */
        gap: 20px; /* Slightly reduced gap for smaller screens */
    }

    .gallery-item img {
        height: 140px; /* Smaller height for mobile screens */
    }
}


    </style>
</head>
<body>
<?php include '..//pages/pagenvbar.php'; ?>
<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LSL_B2_Blog_1920x700-1.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Our Service</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h2> Our Services and Procedure  </h2>
<ul class="features-list">
    <li>Upon your arrival in the country, we will take you to your desired hotel as request.</li>
    <li>Our Tourism Guider from our company will arrive at your hotel at the scheduled time to take you on your booked tours </li>
    <li>Ensuring all your Security</li>
    <li>Providind you with comfortable destination</li>
    <li>Providing a motorbike or car or three- wheeler(TUK-TUK) if you want to travel independetly.</li>
    <li>providing all the guidance you need</li>
</ul>

<section class="gallery">
        <div class="gallery-container">
            <div class="gallery-item">
                <img src="https://d8asu6slkrh4m.cloudfront.net/2019/09/toyota-hiace-commuter-15-passenger-multi-ac-exterior-sri-lanka.jpg" alt="Gallery Image 1">
            </div>
            <div class="gallery-item">
                <img src="https://www.vanhiresrilanka.com/images-vanhire/bus_for_hire/45seater/50seater_Luxury_Coach_Hire_SriLanka.jpg" alt="Gallery Image 2">
            </div>
            <div class="gallery-item">
                <img src="https://media-cdn.tripadvisor.com/media/photo-s/0a/62/c9/4e/taxi-toyota-prius-car.jpg" alt="Gallery Image 3">
            </div>
            <div class="gallery-item">
                <img src="https://hungariandreamers.com/wp-content/uploads/2023/09/Ella41.jpg" alt="Gallery Image 5">
            </div>
        </div>
    </section>
      
    <?php include '..//pages/footerbar.php'; ?> 
</body>
</html>