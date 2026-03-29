<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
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
    font-size: 16px;
    color: #666;
    line-height: 1.8;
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
        font-size: 12px;
    }
}


</style>




</head>
<body>
    
<?php include '..//pages/pagenvbar.php'; ?>


<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/Beach-Holidays-800x520.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Welcome to Our Gallery</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<section class="text-section">
        <h2>Gallery</h2>
        <p>Explore stunning destinations  the Sri Lanka! look  beautiful images of top tourist spots, from tranquil beaches to bustling cities. Get inspired for your next adventure!

</p>
    </section>
    <section class="gallery">
        <div class="gallery-container">
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732809634775.jpg" alt="Gallery Image 1">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732809655090.jpg" alt="Gallery Image 2">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732809720720.jpg" alt="Gallery Image 3">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732809745430.jpg" alt="Gallery Image 4">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732809790559.jpg" alt="Gallery Image 5">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732809847797.jpg" alt="Gallery Image 6">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732809920362.jpg" alt="Gallery Image 7">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732810027232.jpg" alt="Gallery Image 8">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732939135371.jpg" alt="Gallery Image 9">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732939155966.jpg" alt="Gallery Image 10">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732939246225.jpg" alt="Gallery Image 11">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732939313007.jpg" alt="Gallery Image 12">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732958175407.jpg" alt="Gallery Image 13">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732958200624.jpg" alt="Gallery Image 14">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732958295897.jpg" alt="Gallery Image 15">
            </div>
            <div class="gallery-item">
                <img src="/myprojecttourisum/FB_IMG_1732958309908.jpg" alt="Gallery Image 16">
            </div>
        </div>
    </section>
    <?php include '..//pages/footerbar.php'; ?> 

</body>
</html>