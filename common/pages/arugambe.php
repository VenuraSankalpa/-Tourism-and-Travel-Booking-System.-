<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arugmanbe</title>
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
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/LS_ArugamBay_Main_Desktop_1920x700.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Welcome to Arugam Bay</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h2><b>Arugam Bay.</b></h2>
<p><b>Arugam Bay (Tamil: அறுகம் குடா, Sinhala: ආරුගම් බොක්ක​)</b>, known locally as "Arugam Kudah", is situated on the Indian Ocean in the dry zone of Sri Lanka's southeast coast, and a historic settlement of the ancient Batticaloa Territory (Mattakallappu Desam). Arugam Kudah's literal Tamil translation is "Bay of Cynodon dactylon".</p>
<div class="container">
        <!-- Image Section -->
        <div class="text-left">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/arugam-bay-map.jpg" alt="Tourism Image" width="500" height="400">
        </div>

        <!-- Text Section -->
        <div class="text-right">
            <h2><b>Booking Your Trip</b></h2>
            <p>
            A beachside town, Arugam Bay is found on the east coast of Sri Lanka. 
            </p>
        </div>
    </div>



   <div class="sphere-slider">
    <div class="sphere">
        <!-- Images for the Gallery -->
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/04/arugam-bay-map-side_800x900.jpg" alt="Image 1">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBD5dh4o2F3RaHotIUR07toBkKbKNjhoYw9w&s.jpg" alt="Image 2">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSLdyqU0H7N0e8rgjbOFnQjjBN-6SSwTV4d4A&s.jpg" alt="Image 3">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRe0viddG7XYrXzvNQqFvpdvo3hu-TErO7S7w&s.jpg" alt="Image 4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQcn5rn5pSqS2duEHgrf9ypMp6fwPZn28dWzg&s.jpg" alt="Image 5">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIWOm_J66WLk0vVxIRKZdjJ2ywTcCUaFC_5g&s.jpg" alt="Image 6">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSr7kDtaSYbkAcf_EzGZzuL8h85tSo7dmtX4g&s.jpg" alt="Image 7">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRzfDcbcIZKlK_tDOb05Yedi6RMJLGfngosEQ&s.jpg" alt="Image 8">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRR0b73FKSgHvSAA-1up7l9fFB3J69G0T142Q&s.jpg" alt="Image 9">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJwcuQbudATEAME8l5RilECn2WYvzy9lDjfA&s.jpg" alt="Image 10">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS1TC5rymuNN6f_VkDNnhLfwwBifXRoH0b0DQ&s.jpg" alt="Image 11">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvmkvVt6V_nnoBzlG5r5H8gEaMelB1By66NA&s.jpg" alt="Image 12">
    </div>
</div>


<?php include '..//pages/footerbar.php'; ?>
</body>
</html>