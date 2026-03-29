<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback with Slow Autoplay Slider</title>
    <style>
        /* General Styles */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-image: url('https://s1.1zoom.me/big3/387/429616-Kycb.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: whitesmoke;
        }

        .form-box {
            background-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
            padding: 15px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            margin: 120px auto; /* Increased margin-top to move the form further down */
        }

        h3 {
            text-align: center;
            color: black;
            font-size: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 6px;
            font-size: 18px;
            color: black;
        }

        input,
        textarea {
            margin-bottom: 12px;
            padding: 8px;
            border: 1px solid black;
            border-radius: 4px;
            font-size: 14px;
        }

        .radio-group {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 12px;
        }

        button {
            padding: 10px;
            background-color: orchid;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #2c7035;
        }

        .slider-container {
    width: 100%;
    max-width: 1200px; /* Adjust as needed */
    overflow: hidden; /* Hide the slides that are outside the viewport */
}

.slider-wrapper {
    display: flex;
    transition: transform 1s ease-in-out; /* Smooth horizontal transition */
}

.slider-card {
    flex: 0 0 100%; /* Each slide takes full width */
    text-align: center;
    padding: 20px;
}

.slider-card img {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
    margin: 0 auto;
}

.slider-card h3 {
    margin-top: 10px;
    font-size: 20px;
    color: black;
}

.slider-card p {
    font-size: 18px;
    color: black;
}

    </style>
</head>
<body>

<?php include '..//pages/pagenvbar.php'; ?>

    <!-- Feedback Form -->
    <div class="form-box">
        <h3>Feedback Form</h3>
        <form id="feedbackForm" action="http://localhost/myprojecttourisum/common/pages/feedbackconnection.php
" method="POST"> 
            <label for="uname">Name</label>
            <input type="text" id="uname" name="uname" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone No</label>
            <input type="tel" id="phone" name="phone" required>

            <label>Are you satisfied with our service?</label>
            <div class="radio-group">
                <input type="radio" id="yes" name="satisfy" value="yes" checked>
                <label for="yes">Yes</label>
                <input type="radio" id="no" name="satisfy" value="no">
                <label for="no">No</label>
            </div>

            <label for="msg">Write your Suggestions:</label>
            <textarea id="msg" name="msg" rows="4" required></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>

    <h3> Traveles Feedback</h3>
    <!-- Slider Section -->
    <div class="slider-container">
        <div class="slider-wrapper" id="sliderWrapper">
            <div class="slider-card">
                <img src="https://i.pinimg.com/736x/be/a3/67/bea36709ea96b50528b0107a8b6922d0.jpg" alt="Slide 1">
                <h3>Liza</h3>
                <p>I am very excited!</p>
            </div>
            <div class="slider-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-nCXEwq7YzCxYorQF5PmkjeuTpVAM6p-mpg&s.jpg" alt="Slide 2">
                <h3>Saraha</h3>
                <p>Had an amazing experience.</p>
            </div>
            <div class="slider-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSclJrkQg4gF5EdQgwJ2ptnq4J1Xw90yUVieA&s.jpg" alt="Slide 3">
                <h3>Alissa</h3>
                <p>Loved every moment!</p>
            </div>
            <div class="slider-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSILRPByz39xBzJPr_D9FQGIzuwbxbsenIGGw&s.jpg" alt="Slide 4">
                <h3>jorj</h3>
                <p>Highly recommended!</p>
            </div>
            <div class="slider-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQI34iToojYlEYVD0yLMu4WStaAYwmjiDQhZw&s.jpg" alt="Slide 5">
                <h3>JOHN</h3>
                <p>Exceptional service!</p>
            </div>

            <div class="slider-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT9-Bd2-iCHQYZzBknpQEAqXtuXwE8G5EBQ8A&s.jpg" alt="Slide 6">
                <h3>Alina</h3>
                <p>I had an amazing experience! The trip was perfectly organized,<br> and everything went smoothly. I felt taken care of from start to finish!!</p>
            </div>
            <div class="slider-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTDyntdBedkoGt1qEwnVrGO2rKxu1j3TIpudg&s.jpg" alt="Slide 7">
                <h3>Erika</h3>
                <p>"If you're looking for a hassle-free vacation with everything sorted for you,<br> this is the way to go. From stunning locations to fantastic service, it was an unforgettable experience!"
                </p>
            </div>

            <div class="slider-card">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ6kfIVxOBi9TbWcPuGN0LesMWkd54nOJpPSw&s.jpg" alt="Slide 8">
                <h3>Jesika</h3>
                <p>The whole experience exceeded my expectations! The guides were knowledgeable, <br>the transport was comfortable, and I felt like I was part of something special."
                </p>
            </div>

        </div>
    </div>

    <script>
    


    // Slow autoplay slider
    let currentIndex = 0;
    const slides = document.querySelectorAll('.slider-card');
    const sliderWrapper = document.getElementById('sliderWrapper');
    const totalSlides = slides.length;

    // Function to move to the next slide
    function slideNext() {
        currentIndex = (currentIndex + 1) % totalSlides; // Loop through slides
        const offset = -currentIndex * 100; // Adjust the offset for each slide
        sliderWrapper.style.transition = 'transform 1s ease-in-out'; // Smooth transition
        sliderWrapper.style.transform = `translateX(${offset}%)`; // Move slider horizontally
    }

    // Set interval for autoplay (12 seconds interval)
    setInterval(slideNext, 12000); // Change slide every 12 seconds



    
</script>

<?php include '..//pages/footerbar.php'; ?>
</body>
</html>
