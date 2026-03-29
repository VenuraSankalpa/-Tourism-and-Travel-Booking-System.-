<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Auto Slider</title>
    <style>
      * {
        box-sizing: border-box;
      }
      body {
        font-family: Verdana, sans-serif;
        margin: 0;
        background-color: #f4f4f4;
      }
      .slideshow-container {
        width: 100%; 
        height: 480px; 
        position: relative;
        margin: auto;
        overflow: hidden; 
        background: #000; 
      }
      .mySlides {
        display: none;
        width: 100%;
        height: 100%; 
      }
      .mySlides img {
        width: 100%;
        height: 100%; 
        object-fit: cover; 
      }
      .numbertext {
        color: #f2f2f2;
        font-size: 12px;
        padding: 8px 12px;
        position: absolute;
        top: 0;
      }
      .text {
        color: #f2f2f2;
        font-size: 15px;
        padding: 8px 12px;
        position: absolute;
        bottom: 8px;
        width: 100%;
        text-align: center;
      }
      .dot-container {
        text-align: center;
        margin-top: 15px;
      }
      .dot {
        height: 15px;
        width: 15px;
        margin: 0 2px;
        background-color: #bbb;
        border-radius: 50%;
        display: inline-block;
        transition: background-color 0.6s ease;
      }
      .active {
        background-color: #717171;
      }
      @keyframes fade {
        from {
          opacity: 0.4;
        }
        to {
          opacity: 1;
        }
      }
      .fade {
        animation-name: fade;
        animation-duration: 1.5s;
      }
      @media only screen and (max-width: 600px) {
        .slideshow-container {
          height: 300px; 
        }
      }
    </style>
  </head>
  <body>
    
    <div class="slideshow-container">
      <div class="mySlides fade">
        <div class="numbertext">1 / 4</div>
        <img src="/myprojecttourisum/image7.jpg" alt="Image 1">
        <div class="text" style="color:black"> <i style= "font-size:2vw;">WildLife</i></div>
      </div>

      <div class="mySlides fade">
        <div class="numbertext"> 2 / 4</div>
        <img src="/myprojecttourisum/image3.jpg" alt="Image 2">
        <div class="text"style="color:black"><i style= "font-size:2vw;">Culture</i></div>
      </div>

      <div class="mySlides fade">
        <div class="numbertext">3 / 4</div>
        <img src="/myprojecttourisum/image8.jpg" alt="Image 3">
        <div class="text"style="color:black"><i style= "font-size:2vw;">Surfing</i></div>
      </div>
      <div class="mySlides fade">
        <div class="numbertext">3 / 4</div>
        <img src="/myprojecttourisum/image9.jpg" alt="Image 3">
        <div class="text"style="color:black"> <i style= "font-size:2vw;">EnjoyLife</i></div>
      </div>
    </div>

    
    <div class="dot-container">
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </div>

    
    <script>
      let slideIndex = 0;
      showSlides();

      function showSlides() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        for (i = 0; i < slides.length; i++) {
          slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {
          slideIndex = 1;
        }
        for (i = 0; i < dots.length; i++) {
          dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex - 1].style.display = "block";
        dots[slideIndex - 1].className += " active";
        setTimeout(showSlides, 2000); 
      }
    </script>

    
    <?php include 'common/navbar.php'; ?>
    <marquee width="100%" direction="right" behavior="scroll" scrollamount="4">
      <i><b>Welcome! into the Register System.</b></i>
    </marquee>
  </body>
</html>
