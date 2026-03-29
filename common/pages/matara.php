<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matara</title>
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
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LSL_B2_Main-landing-page_1920x700-1.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Welcome to Mathara</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>


<h2><b>Mathara.</b></h2>
<p><b>Matara (Sinhala: මාතර, romanized: Māthara)</b> is a major city in Sri Lanka, on the southern coast of Southern Province. It is the second largest city in Southern Province. It is 160 km (99 mi) from Colombo. It is a major commercial hub, and it is the administrative capital and largest city of Matara District.Matara historically belongs to the area that was called the Kingdom of Ruhuna, which was one of the three kingdoms in Sri Lanka (Thun Sinhalaya තුන් සිංහලය). According to Thotagamuwe Sri Rahula Thera's Paravi Sndesaya King Weerabamapanam made Matara as his capital and named it "Mapatuna". The temple in the middle of the town is also built by ancient kings, and now it is a very popular sacred place among the Buddhists in the area.

In the 16th and 18th centuries, Matara was ruled by the Portuguese and the Dutch respectively.

In 1756, the Dutch captured the Maritime Province and divided it into four administrative areas — Sabaragamuwa, Sath Korle, Sathara Korele and Matara. Out of these, Matara District covered the largest area (essentially the whole of the Southern Province up to the Kalu River). In the deed given by King Dharmapala to the Dutch, it mentioned that the area of Matara District extended from Kotte to the Walawe River.

In 1760, the fort was successfully attacked by forces from the Kingdom of Kandy. Matara maintained in the hands of the Sinhalese for almost one year. In 1762, the Dutch recaptured Matara Fort, without any significant resistance. Matara was the second most important fort, behind Galle fort, for the southern maritime provinces of the Dutch and a commanding base for some inland forts.

In 1796, the fort was ceremoniously handed over to the British. The Dutch and English culture and architecture can still be seen throughout the area. The lighthouse at Dondra Head was built by the Dutch, and it is considered one of the oldest lighthouses in Sri Lanka. The two fortresses, the Matara fort and the Star fort, that were built by the Dutch can be found in the city. Other important Colonial works are the St Mary's Church and the marketplace at Nupe Junction.</p>
<div class="container">
        <!-- Image Section -->
        <div class="text-left">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/matara-map.jpg" alt="Tourism Image" width="500" height="400">
        </div>
        <div class="text-right">
            <h2><b>Booking Your Trip</b></h2>
            <p>
            Matara is a busy, booming and sprawling commercial town. Matara's main attractions are its ramparts, Dutch architecture, a well-preserved fort and its street life.
            </p>
            <h2>Specialy Main place to visit</h2>
            <ul type="disk">
                <li>Galle</li>
                <li>Mirissa</li>
                <li>Koggala</li>
                <li>Ahangama</li>
                <li>Waligama</li>
                <li>Kaburugamuwa</li>
            </ul>
        </div>
    </div>

    <div class="sphere-slider">
    <div class="sphere">
        <!-- Images for the Gallery -->
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS2nJSmowUcBl9fIr2bWDG5Z-sohHiUEakGeQ&s.jpg" alt="Image 1">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT-rDKTrDnslnU9bfNKpklAdmuDgZUZSQKZ8Q&s.jpg" alt="Image 2">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTLOCcSyCgWduzJLL7rwK8v2sUXNHK-RwW2aw&s.jpg" alt="Image 3">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS0uV6SLKjnJW66RMLy62Mzltz4MwWn7gcQLA&s.jpg" alt="Image 4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQEiGyyJdRmknbWvuR1pZf60WIi8XdjeuLvdQ&s.jpg" alt="Image 5">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQbgRBaHCd_gR1mhXh-h3mHSGig_cmCM0DotA&s.jpg" alt="Image 6">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQd19EmL8qSWfuFaupq7NrO60-y7cFGQtbf_w&s.jpg" alt="Image 7">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTRtjZ_BLhBOAeIZuw_NbTORDXZ8dgeSqow2Q&s.jpg" alt="Image 8">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRHjLejMiJpP2CDY3-KsgFqVBDiwhhCG3Ea0Q&s.jpg" alt="Image 9">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTubGSioV9Ibolu9AT6d8VEEGbB_XHqDJ1FmQ&s.jpg" alt="Image 10">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTJ3CBBiU2KV7GYm_31WYUcixOC4qT2o-g9Pw&s.jpg" alt="Image 11">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSClcGpAybZsBizd1Zaylzv13JTt7ytbvBnmA&s.jpg" alt="Image 12">
    </div>
</div>
<?php include '..//pages/footerbar.php'; ?>
</body>
</html>