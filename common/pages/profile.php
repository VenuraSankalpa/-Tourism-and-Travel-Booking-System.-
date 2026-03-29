<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome Profile</title>
  <style>
   
    
    .video-container {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      overflow: hidden;
    }

    #video-bg {
      width:300px;
      height: 100%;
      object-fit: cover;
    }




    
    .content {
      color: white;
      text-align: center;
      position: relative;
      top: 50%;
      transform: translateY(-50%);
      z-index: 1;
    }

    .content h1 {
      font-size: 50px;
      margin-bottom: 20px;
    }

    .content button {
      font-size: 18px;
      padding: 10px 20px;
      background-color: rgba(0, 0, 0, 0.7);
      color: white;
      border: 2px solid white;
      border-radius: 5px;
      cursor: pointer;
    }

    .content button:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }
    .showcase video
{
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0.8;
}

.overlay
{
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
 
}


body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #ffffff;
      color: #000;
      line-height: 1.6;
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      padding: 50px;
      max-width: 1200px;
      margin: auto;
    }

    .text-left {
      flex: 1;
      max-width: 50%;
      text-align: left;
      padding: 20px;
    }

    .text-left h1 {
      font-size: 3em;
      font-weight: bold;
      margin: 0;
      text-transform: uppercase;
    }

    .text-left h1 span {
      display: block;
      font-size: 1.5em;
      font-style: italic;
      margin-bottom: 20px;
      color: #f15a29;
    }

    .text-right {
      flex: 1;
      max-width: 50%;
      padding: 20px;
    }

    .text-right h2 {
      font-size: 1.8em;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .text-right p {
      font-size: 1.1em;
      margin-bottom: 20px;
    }

    .text-right a {
      font-size: 1em;
      color: #13357B;
      text-decoration: none;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      border: 2px solid #13357B;
      padding: 10px 20px;
      border-radius: 5px;
      transition: background-color 0.3s, color 0.3s;
    }

    .text-right a:hover {
      background-color: #13357B;
      color: #fff;
    }

    .text-right a span {
      margin-left: 8px;
      font-size: 1.2em;
    }



.discover-around {
    padding: 40px 20px; /* Adds padding around the section */
    background-color: #f9f9f9; /* Sets a light background color */
    font-family: Arial, sans-serif; /* Ensures clean and professional fonts */
    color: #333; /* Sets a neutral text color */
    text-align: left; /* Aligns all text to the left */
}

/* Container alignment for left corner */
.discover-around .container {
    max-width: 1200px; /* Limits the width of the content */
    margin: 0; /* Aligns the content to the left */
    text-align: left; /* Ensures left alignment of text */
    padding-left: 20px; /* Adds space from the left edge */
}

/* Text wrapper styles */
.text-wrapper {
    max-width: 800px; /* Limits the width of the text container */
    margin: 0; /* Removes centering to align left */
    padding: 0; /* Removes extra padding */
}

/* Heading styles */
.text-wrapper h2 {
    font-size: 32px; /* Sets the font size for the heading */
    line-height: 1.4; /* Adds spacing between lines */
    color: #222; /* Ensures a bold heading color */
    margin-bottom: 15px; /* Adds space below the heading */
}

.text-wrapper h2 .script {
    font-style: italic; /* Adds an italic style for emphasis */
    color: #444; /* Slightly lighter color for the script text */
}

/* Paragraph styling */
.text-wrapper p {
    font-size: 16px; /* Sets a readable font size */
    line-height: 1.8; /* Increases line spacing for better readability */
    margin-bottom: 20px; /* Adds space below the paragraph */
    text-align: justify; /* Justifies the paragraph text */
}

/* Button (Link) styles */
.def-link {
    display: inline-block; /* Makes the link appear like a button */
    padding: 10px 20px; /* Adds padding inside the link */
    background-color: #0056b3; /* Sets a blue background for the link */
    color: #fff; /* Sets the text color to white */
    text-decoration: none; /* Removes the underline from the link */
    border-radius: 5px; /* Adds rounded corners */
    font-size: 14px; /* Sets a readable font size */
    font-weight: bold; /* Emphasizes the link text */
    transition: background-color 0.3s; /* Adds a hover effect */
    margin-top: 10px; /* Adds spacing above the link */
}

.def-link:hover {
    background-color: #003d80; /* Darkens the background on hover */
}

.def-link svg {
    margin-left: 10px; /* Adds space between the text and the icon */
    vertical-align: middle; /* Aligns the icon vertically with the text */
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        flex-direction: column; /* Stacks elements vertically */
        padding: 20px; /* Adjusts padding for smaller screens */
    }

    .text-wrapper h2 {
        font-size: 24px; /* Reduces heading size on smaller screens */
    }

    .text-wrapper p {
        font-size: 14px; /* Reduces paragraph font size */
    }

    .def-link {
        font-size: 12px; /* Adjusts link font size for smaller devices */
    }
}






body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        .destination-slider {
            padding: 20px;
            background: #fff;
        }

        .destination-slider .item {
            text-align: center;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .destination-slider .item:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .destination-slider .img-holder img {
            width: 100%;
            border-radius: 10px;
        }

        .destination-slider .desc {
            margin-top: 15px;
        }

        .destination-slider .desc .light {
            font-size: 0.9em;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }

        .destination-slider .desc h3 {
            font-size: 1.4em;
            color: #333;
            margin: 0;
        }

        .owl-dots {
            margin-top: 15px;
        }

        .owl-dots .owl-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            margin: 5px;
            background: #ccc;
            border-radius: 50%;
            cursor: pointer;
        }

        .owl-dots .owl-dot.active {
            background: #000;
        }

        .owl-nav button {
            background: none;
            border: none;
            font-size: 1.5em;
            color: #555;
            transition: color 0.3s ease;
        }

        .owl-nav button:hover {
            color: #000;
        }
  /* General Button Style */
.btn {
    padding: 10px 20px;   /* Default padding for buttons */
    font-size: 16px;      /* Default text size */
    background-color: #008CBA; /* Custom background color */
    color: white;
    text-decoration: none;
    border-radius: 4px;
    border: none;
    display: inline-block; /* Ensure buttons remain inline */
    transition: background-color 0.3s ease;
    text-align: center;  /* Center-align text in the button */
}

/* Button hover state */
.btn:hover {
    background-color: #005f73; /* Darker shade on hover */
}

/* Align Button and Text in the Same Line */
.desc {
    display: flex;         /* Flexbox for alignment */
    flex-direction: column; /* Align elements vertically */
    align-items: center;    /* Center-align content */
    text-align: center;     /* Center-align text */
    gap: 10px;              /* Space between the text and button */
}

/* Carousel Item Styling */
.item {
    display: flex;
    flex-direction: column; /* Stack image and description vertically */
    align-items: center;    /* Center everything */
    gap: 15px;              /* Space between the image and text */
}

/* Image Styling */
.img-holder {
    width: 100%;
    overflow: hidden;
}

.img-holder img {
    width: 100%;           /* Make image responsive */
    height: auto;          /* Keep aspect ratio */
    object-fit: cover;     /* Fill the image container */
    max-height: 300px;     /* Limit height for large screens */
}

/* Adjust Image Size for Medium and Small Screens */
@media (max-width: 1200px) {
    .img-holder img {
        max-height: 250px; /* Reduce image height */
    }

    .btn {
        font-size: 14px;    /* Smaller text for medium screens */
        padding: 8px 16px;  /* Adjust padding */
    }
}

@media (max-width: 600px) {
    .img-holder img {
        max-height: 200px; /* Further reduce image height */
    }

    .btn {
        font-size: 12px;    /* Smaller text for mobile screens */
        padding: 6px 12px;  /* Adjust padding for smaller screens */
    }
}



  </style>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

</head>
<body>
  
  <?php include '..//pages/pagenvbar.php'; ?>

  <video src="/myprojecttourisum/video3.mp4"  autoplay loop muted width="1380px"></video>
    <div class="overlay"></div>
    
    <div class="container">
    <div class="text-left">
      <h1><span>Sri Lanka is Back!</span> Love Sri Lanka</h1>
    </div>
    <div class="text-right">
      <h2>Sri Lanka bags Gold – Wanderlust Awards</h2>
      <p>Sri Lanka named <strong><em>“Most Desirable Island in the World”</em></strong> by Wanderlust UK.</p>
      <p>Sri Lanka has been voted the Most Desirable Island in the World at the in the UK. Considered one of the most thrilling turnarounds, Sri Lanka has risen from eighth place last year to claim the Gold award, reaffirming the island’s captivating appeal and diverse offerings, as recognized by over 200,000 passionate travelers who voted for their favorite destinations.</p>
      <a href="//localhost/myprojecttourisum/common/pages/about.php">
        About Us
        <span>&#8594;</span>
      </a>
    </div>
  </div>



  <section class="discover-around common-home">
    <div class="container">
        <div class="text-wrapper">
            <h2>DestinationGuide<br><span class="script">Holiday in Sri Lanka</span></h2>
            <p><b>
                Sri Lanka is a meeting place of friendly faces who share their homes and trade; 
                a space for spiritual healing; a land for learning from the old and the new; 
                a hub of commercial activity; a spot for tranquility. Sri Lanka casts a spell unlike anywhere else. 
                It draws people in, not with artificial attractions and grand gestures, 
                but by spellbinding soul and sincerity.</b>
            </p>
                   </div>
    </div>
</section>
<!-- Destination Guide -->
<section class="destination-guide">
    <h1 style="text-align: center;">Destination Guide</h1>
    <p style="text-align: center; color: #555;">Holiday in Sri Lanka</p>
    
    <!-- Carousel Container -->
    <div class="destination-slider owl-carousel">
        <!-- Colombo Item -->
        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image40.jpg" alt="Colombo">
            </div>
            <div class="desc">
                <span class="light"> image Colombo </span>
                <h3>Colombo</h3>
                <!-- Add a clickable link -->
                <a href=" /myprojecttourisum/common/pages/colombo.php"; class="btn">  Colombo</a>
            </div>
        </div>

        <!-- Kandy Item -->
        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image41.jpg" alt="Kandy">
            </div>
            <div class="desc">
                <span class="light">image Kandy</span>
                <h3>Kandy</h3>
                <!-- Add a clickable link -->
                <a href="/myprojecttourisum/common/pages/kandy.php" class="btn"> Kandy</a>
            </div>
        </div>

        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image42.jpg" alt="Anurdhapura">
            </div>
            <div class="desc">
                <span class="light">image Anurdhapura</span>
                <h3> Anurdhapura</h3>
                <!-- Add a clickable link -->
                <a href="/myprojecttourisum/common/pages/anurdhapura.php" class="btn"> Anurdhapura</a>
            </div>
        </div>
        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image50.jpg" alt="Galle">
            </div>
            <div class="desc">
                <span class="light">image Ella</span>
                <h3>Ella</h3>
                <!-- Add a clickable link -->
                <a href="/myprojecttourisum/common/pages/ella.php" class="btn"> Ella</a>
            </div>
        </div>
        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image44.jpg" alt="Matara">
            </div>
            <div class="desc">
                <span class="light">image Matara</span>
                <h3>Matara</h3>
                <!-- Add a clickable link -->
                <a href="/myprojecttourisum/common/pages/matara.php" class="btn"> Matara</a>
            </div>
        </div>
        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image45.jpg" alt="Yala">
            </div>
            <div class="desc">
                <span class="light">image Yala</span>
                <h3>Yala</h3>
                <!-- Add a clickable link -->
                <a href="../pages/yala.php" class="btn"> Yala</a>
            </div>
        </div>
        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image46.jpg" alt="Hikkaduwa">
            </div>
            <div class="desc">
                <span class="light">image Hikkaduwa</span>
                <h3>Hikkaduwa</h3>
                <!-- Add a clickable link -->
                <a href="/myprojecttourisum/common/pages/hikkaduwa.php" class="btn"> Hikkaduwa</a>
            </div>
        </div>
        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image47.jpg" alt="Kalpitiya">
            </div>
            <div class="desc">
                <span class="light">image Kalpitiya</span>
                <h3>Kalpitiya</h3>
                <!-- Add a clickable link -->
                <a href="/myprojecttourisum/common/pages/kalpitiya.php" class="btn"> Kalpitiya</a>
            </div>
        </div>
        <div class="item">
            <div class="img-holder">
                <img src="/myprojecttourisum/image48.jpg" alt="Trincomalee">
            </div>
            <div class="desc">
                <span class="light">image Trincomalee</span>
                <h3>Trincomalee</h3>
                <!-- Add a clickable link -->
                <a href="/myprojecttourisum/common/pages/trinkomale.php" class="btn"> Trincomalee</a>
            </div>
        </div>
        <div class="item">
        <div class="img-holder">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/LS_ArugamBay_Main_C2_500x520.jpg" alt="Trincomalee">
        </div>
        <div class="desc">
            <span class="light">Image ArugamBay </span>
            <h3>ArugamBay</h3>
            <a href="/myprojecttourisum/common/pages/arugambe.php" class="btn"> ArugamBay</a>
        </div>
    </div>
    </div>
</section>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
    $(document).ready(function () {
        $(".destination-slider").owlCarousel({
            items: 8,              // Number of items visible
            loop: true,            // Enable looping
            autoplay: true,        // Autoplay enabled
            autoplayTimeout: 3000, // Autoplay interval (ms)
            autoplayHoverPause: true, // Pause autoplay on hover
            nav: true,             // Show navigation arrows
            dots: true,            // Show navigation dots
            margin: 20,            // Space between items
            responsive: {
                0: { items: 1 },   // 1 item for small screens
                600: { items: 2 }, // 2 items for medium screens
                900: { items: 3 }, // 3 items for large screens
                1200: { items: 8 } // 8 items for extra-large screens
            }
        });
    });
</script>

<?php include '..//pages/footerbar.php'; ?>
</body>
</html>