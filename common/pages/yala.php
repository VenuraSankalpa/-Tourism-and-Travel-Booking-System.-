<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yala</title>
    <style>

/* Container for the image and overlays */
.image-with-background {
    position: relative;
    display: inline-block;
    width: 1385px; /* Adjust width as needed */
    height: 600px; /* Adjust height as needed */
    overflow: hidden;
    border-radius: 10px; /* Optional: Rounded corners */
}

/* Style for the image */
.image-with-background img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Ensures the image fills the container without distortion */
    display: block;
}

/* Half background overlay */
.image-with-background .background-overlay {
    position: absolute;
    top: 50%; /* Start overlay halfway */
    left: 0;
    width: 100%;
    height: 50%; /* Cover bottom half */
    background-color: rgba(0, 0, 0, 0.1); /* Semi-transparent black background */
    z-index: 1; /* Place it above the image */
}

/* Text overlay */
.image-with-background .text-overlay {
    position: absolute;
    bottom: 10%; /* Position text within the overlay */
    left: 10%;
    z-index: 2; /* Place text above the background overlay */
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
            line-height: 1.8; /* Adjust line spacing */
            margin: 20px;
            color: #333;
        }

        h2 {
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            text-align: justify; /* Ensures text is evenly aligned on both sides */
            font-size: 16px;
        }

        b {
            font-weight: bold;
        }

        /* Styling for the last line alignment */
        .end-line {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
        }



        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        /* Container Styling */
        .container {
            display: flex;
            flex-wrap: wrap; /* Allows responsiveness by stacking elements */
            align-items: center; /* Vertically align items */
            gap: 20px; /* Space between image and text */
        }

        /* Image Styling */
        .text-left img {
            max-width: 100%; /* Ensures responsiveness */
            height: 400px;
            border-radius: 10px; /* Optional: Adds rounded corners */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Adds a subtle shadow */
        }

        /* Text Styling */
        .text-right {
            flex: 1; /* Ensures text takes remaining space */
        }

        .text-right h2 {
            font-size: 28px;
            font-weight: bold;
            margin: 0;
            color: #333;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                flex-direction: column; /* Stack elements vertically on smaller screens */
            }

            .text-right h2 {
                font-size: 24px; /* Adjust heading size for smaller screens */
                text-align: center; /* Center-align text */
            }
        }


   /* Sphere Slider Container */
.sphere-slider {
    width: 100%; /* Full width of the container */
    overflow: hidden; /* Hide overflowing content */
    position: relative;
    background: #f5f5f5; /* Optional background color */
    padding: 10px 0;
}

/* Horizontal Scrolling Gallery */
.sphere {
    display: flex; /* Display images in a horizontal line */
    gap: 10px; /* Add spacing between images */
    animation: scroll 20s linear infinite; /* Auto-scroll animation */
    width: max-content; /* Ensure the container fits its content */
}

/* Individual Images */
.sphere img {
    width: 100px; /* Square dimensions */
    height: 100px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Optional shadow */
    object-fit: cover; /* Ensure images fit within square dimensions */
}

/* Keyframes for Auto-Scrolling */
@keyframes scroll {
    from {
        transform: translateX(0); /* Start from the first image */
    }
    to {
        transform: translateX(-100%); /* Scroll all images left */
    }
}

/* Infinite Scrolling Behavior */
.sphere {
    animation: scroll 20s linear infinite;
}

.sphere:hover {
    animation-play-state: paused; /* Pause scrolling on hover */
}


    </style>
</head>
<body>
    
<?php include '..//pages/pagenvbar.php'; ?>

<div class="image-with-background">
    <img src="/myprojecttourisum/image60.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Yala National Park Sri Lanka</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h2><b>Yala National Park.</b></h2>
<p><b>Yala (යාල) National Park</b> is the most visited and second largest national park in Sri Lanka, bordering the Indian Ocean. The park consists of five blocks, three of which are now open to the public. There are also two adjoining parks, Kumana National Park or 'Yala East' and Lunugamvehera National Park. The blocks have individual names, such as Palatupana (Block 1). It is situated in the southeastern region of the country, in the Southern Province and Uva Province. The park covers 979 square kilometres (378 sq mi) and is located about 300 kilometres (190 mi) from Colombo. Yala was designated as a wildlife sanctuary in 1900, along with Wilpattu, designated in 1938, as the first two designated national parks in Sri Lanka. The park is best known for its variety of wildlife and is important conservation of Sri Lankan elephants, Sri Lankan leopards and aquatic birds.

There are six national parks and three wildlife sanctuaries in the vicinity of Yala. Among the largest is Lunugamvehera National Park. The park is situated in the dry semi-arid climatic region and rain is received mainly during the northeast monsoon. Yala hosts a variety of ecosystems ranging from moist monsoon forests to freshwater and marine wetlands. It is one of the 70 Important Bird Areas (IBAs) in Sri Lanka. Yala harbors 215 bird species including six endemic species of Sri Lanka. The number of mammals that has been recorded from the park is 44, and it has one of the highest leopard densities in the world.

The area around Yala has hosted several ancient civilizations. Two important Buddhist pilgrim sites, Sithulpahuwa and Magul Vihara, are situated within the park. The 2004 Indian Ocean tsunami caused severe damage on the Yala National Park and 250 people died in its vicinity. The number of visitors has been on the rise since 2009, after the security situation in the park improved.</p>
<div class="container">
        <!-- Image Section -->
        <div class="text-left">
            <img src="/myprojecttourisum/Yala-Map.jpg" alt="Tourism Image" width="500" height="400">
        </div>

        <!-- Text Section -->
        <div class="text-right">
            <h2><b>Booking Your Trip</b></h2>
            <p>
                Plan your visit to Yala National Park today and experience the breathtaking beauty of Sri Lanka's wildlife. 
                Whether you're seeking adventure or tranquility, Yala offers an unforgettable journey into the heart of nature. 
                Start your adventure now!
            </p>
        </div>
    </div>



   <div class="sphere-slider">
    <div class="sphere">
        <!-- Images for the Gallery -->
        <img src="/myprojecttourisum/FB_IMG_1732706239314.jpg" alt="Image 1">
        <img src="/myprojecttourisum/FB_IMG_1732706217796.jpg" alt="Image 2">
        <img src="/myprojecttourisum/FB_IMG_1732706191460.jpg" alt="Image 3">
        <img src="/myprojecttourisum/FB_IMG_1732706172324.jpg" alt="Image 4">
        <img src="/myprojecttourisum/FB_IMG_1732706156150.jpg" alt="Image 5">
        <img src="/myprojecttourisum/FB_IMG_1732706136915.jpg" alt="Image 6">
        <img src="/myprojecttourisum/FB_IMG_1732706098966.jpg" alt="Image 7">
        <img src="/myprojecttourisum/FB_IMG_1730985826903.jpg" alt="Image 8">
        <img src="/myprojecttourisum/FB_IMG_1730985805038.jpg" alt="Image 9">
        <img src="/myprojecttourisum/FB_IMG_1730985799171.jpg" alt="Image 10">
        <img src="/myprojecttourisum/FB_IMG_1730985781544.jpg" alt="Image 11">
        <img src="/myprojecttourisum/FB_IMG_1730985772375.jpg" alt="Image 12">
    </div>
</div>
<?php include '..//pages/footerbar.php'; ?>
</body>
</html>