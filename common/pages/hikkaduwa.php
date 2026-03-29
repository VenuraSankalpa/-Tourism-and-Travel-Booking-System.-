<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIkkaduwa</title>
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
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/07/LS_B2_Hikkaduwa_1920x700.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Welcome to Hikkaduwa</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h2><b>Hikkaduwa.</b></h2>
<p><b>Hikkaduwa </b> a coastal town in south-west of Sri Lanka. It's a world famous beach holiday destination,[2] well known for its scenic beaches [1], coral reef sanctuary, surfing and nightlife.[3]

Hikkaduwa might be the most popular surf spot on the Sri Lankan south-west coast.[4]

Located in the Galle District, Hikkaduwa is divided into three main areas (from north to south) : the Sri Lankan town, then the very lively tourist area, then the upmarket area[5][6]Thiranagama.

History
In the sixties, many hippies came to live in Hikkaduwa which was nicknamed Hippiduwa.[7]

Its economy was based on fishing and coconut cultivation, which was replaced by tourism when its golden sandy beaches were widely discovered in the 1960s.

The 2004 Indian Ocean tsunami affected Hikkaduwa along with many nearby villages.</p>
<div class="container">
        <!-- Image Section -->
        <div class="text-left">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/hikkaduwa-map.jpg" alt="Tourism Image" width="500" height="400">
        </div>

        <!-- Text Section -->
        <div class="text-right">
            <h2><b>Booking Your Trip</b></h2>
            <p>
            Snorkelling, diving, surfing and a whole host of other watersports are on offer in Hikkaduwa, coupled with interesting historical sites; explore the myriad of things to do here!
            </p>
        </div>
    </div>



   <div class="sphere-slider">
    <div class="sphere">
        <!-- Images for the Gallery -->
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/LS_BLOG28_C1_800x520.jpg" alt="Image 1">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LSL_B2_Sea-Turtle-Hatchery-and-Rescue-Centre_800x520.jpg" alt="Image 2">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LSL_B2_Hikkaduwa-Beach_800x520.jpg" alt="Image 3">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/The-Southern-Coast%E2%80%99s-Guide-On-Fun-Date-Ideas_800x520.jpg" alt="Image 4">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LSL_B2_Hikkaduwa-National-Park_800x520.jpg" alt="Image 5">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTKrFMiUUKs2ENagRlvo5MgQfN5iyJZ5mvLSQ&s.jpg" alt="Image 6">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSkn413achsP3duVvqY8JPLWlKfNcVvRyYNZQ&s.jpg" alt="Image 7">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQrIVQ-p_09uIcK4lOoqNmQg6cL3mJUGJYVA&s.jpg" alt="Image 8">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0KnRLv0VXuv_KeFmr6DT6yiodglK8h3AHBA&s.jpg" alt="Image 9">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTSa5aOYrQxKnp_WkFgs9tcsj4t0GjvRp8Amg&s.jpg" alt="Image 10">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQXUE8-HsKl7oOoghw7pbpXLf_75Qr3mYCPQg&s.jpg" alt="Image 11">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTWJWg1bv79kh9OSXOHCRa9iCu2H5en7O0hIQ&s.jpg" alt="Image 12">
    </div>
</div>


<?php include '..//pages/footerbar.php'; ?>
</body>
</html>