<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
            line-height: 1.8; 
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
            text-align: justify; 
            font-size: 16px;
        }

        b {
            font-weight: bold;
        }

        
        .end-line {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
        }



        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        
        .container {
            display: flex;
            flex-wrap: wrap; 
            align-items: center; 
            gap: 20px; 
        }

        
        .text-left img {
            max-width: 100%; 
            height: 400px;
            border-radius: 10px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

       
        .text-right {
            flex: 1; 
        }

        .text-right h2 {
            font-size: 28px;
            font-weight: bold;
            margin: 0;
            color: #333;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column; 
            }

            .text-right h2 {
                font-size: 24px; 
                text-align: center; 
            }
        }


  
.sphere-slider {
    width: 100%; 
    overflow: hidden; 
    position: relative;
    background: #f5f5f5; 
    padding: 10px 0;
}


.sphere {
    display: flex; 
    gap: 10px; 
    animation: scroll 20s linear infinite; 
    width: max-content; 
}


.sphere img {
    width: 100px; 
    height: 100px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); 
    object-fit: cover; 
}


@keyframes scroll {
    from {
        transform: translateX(0); 
    }
    to {
        transform: translateX(-100%); 
    }
}


.sphere {
    animation: scroll 20s linear infinite;
}

.sphere:hover {
    animation-play-state: paused; 
}



    </style>
</head>
<body>
<?php include '..//pages/pagenvbar.php'; ?>

<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/ella-map-side_800x900.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Welcome to Ella</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h2><b>Ella.</b></h2>
<p><b>Ella (Sinhala: ඇල්ල, lit. 'fall'; Tamil: எல்ல)</b> is a small town in the Badulla District of Uva Province, Sri Lanka governed by an Urban Council. It is approximately 200 kilometres (120 mi) east of Colombo and is situated at an elevation of 1,041 metres (3,415 ft) above sea level.[2] The area has a rich bio-diversity, dense with numerous varieties of flora and fauna. Ella is surrounded by hills covered with cloud forests and tea plantations. The town has a cooler climate than surrounding lowlands, due to its elevation. The Ella Gap allows views across the southern plains of Sri Lanka.[3]</p>
<div class="container">
        <!-- Image Section -->
        <div class="text-left">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/Ella-Map.jpg" alt="Tourism Image" width="500" height="400">
        </div>

        <!-- Text Section -->
        <div class="text-right">
            <h2><b>Booking Your Trip</b></h2>
          <ul type= "disk">
            <li>Hatton</li>
            <li>Haputale</li>
            <li>Badulla</li>
            <li>Bandarawela</li>
            <li>Peradeniya</li>
          </ul>
            
        </div>
    </div>



   <div class="sphere-slider">
    <div class="sphere">
        <!-- Images for the Gallery -->
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/LS_BLOG1_C1_800x520.jpg" alt="Image 1">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LSL_B2_Blog_800x520-4.jpg" alt="Image 2">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/Discover-the-Ramayana-Trail-A-Guide-for-Group-Travellers_800x520.jpg" alt="Image 3">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/LS_DiyalumaFalls_C1_800x520.jpg" alt="Image 4">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/LS_DiyalumaFalls_C1_800x520.jpg" alt="Image 5">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/LS_BLOG25_C1_800x520.jpg" alt="Image 6">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LS_B3_Blog_800x520-5.jpg" alt="Image 7">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LS_B3_blog_800x520-1.jpg" alt="Image 8">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/LS_Ella_Main_Desktop_1920x700.jpg" alt="Image 9">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSodzBI53840UFk4Wv8EGE_VX4zRLWQQ16xoQ&s.jpg" alt="Image 10">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSwEN97IRYkUaddmiUb5dlveFvUmjRHsoQ-tw&s.jpg" alt="Image 11">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRrrjuUtWkZew6L9nMDGMjx8Iw3kqBugVlQ-Q&s.jpg" alt="Image 12">
    </div>
</div>


<?php include '..//pages/footerbar.php'; ?>  
</body>
</html>