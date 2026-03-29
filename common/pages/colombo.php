<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colombo</title>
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
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/key-destinations_1920x700-2.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Welcome to Colombo</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h2><b>Colombo.</b></h2>
<p><b>Colombo (/kəˈlʌmboʊ/ kə-LUM-boh;[2] Sinhala: කොළඹ, romanized: Koḷam̆ba, IPA: [ˈkoləᵐbə]; Tamil: கொழும்பு, romanized: Koḻumpu, IPA: [koɻumbɯ])</b> is the executive and judicial capital[3] and largest city of Sri Lanka by population. According to the Brookings Institution, the Colombo metropolitan area has a population of 5.6 million,[4][5][6][7] and 752,993[1] in the Municipality. It is the financial centre of the island and a tourist destination.[8] It is located on the west coast of the island and adjacent to the Greater Colombo area which includes Sri Jayawardenepura Kotte, the legislative capital of Sri Lanka, and Dehiwala-Mount Lavinia. Colombo is often referred to as the capital since Sri Jayawardenepura Kotte is itself within the urban/suburban area of Colombo. It is also the administrative capital of the Western Province and the district capital of Colombo District. Colombo is a busy and vibrant city with a mixture of modern life, colonial buildings and monuments.[9]

It was made the capital of the island when Sri Lanka was ceded to the British Empire in 1815,[10] and its status as capital was retained when the nation became independent in 1948. In 1978, when administrative functions were moved to Sri Jayawardenepura Kotte, Colombo was designated as the commercial capital of Sri Lanka.</p>
<div class="container">
        <!-- Image Section -->
        <div class="text-left">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/Colombo-Map-1.jpg" alt="Tourism Image" width="500" height="400">
        </div>

        <!-- Text Section -->
        <div class="text-right">
            <h2><b>Booking Your Trip</b></h2>
            <p>
            The commercial capital of Sri Lanka; Colombo is a bustling city with a rich history, packed with a plethora of things to do and mesmerizing attractions from city temples to skyrise buildings, verdant parks and national monuments. The city is a potpourri of cultures, religions and races making it the most diverse on the island.
            </p>
        </div>
    </div>



   <div class="sphere-slider">
    <div class="sphere">
        <!-- Images for the Gallery -->
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/LSL_Cropped_Colombo_National_Museum_800x520.jpg" alt="Image 1">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/LSL_Cropped_Colombo_Lotus_Tower_800x520.jpg" alt="Image 2">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/LSL_Cropped_Old_Dutch_Hospital_800x520.jpg" alt="Image 3">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/LSL_Cropped_Seema_Malakaya_800x520.jpg"alt="Image 4">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/LSL_Cropped_Red-Mosque_800x520.jpg" alt="Image 5">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/LSL_Cropped_Gangaramaya_Temple_800x520.jpg" alt="Image 6">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/800x520-2.jpg" alt="Image 7">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT4TFCBGt_n1XGUkPxAkWRm-3tkbbjd6axLoA&s.jpg" alt="Image 8">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTTKYOW6HZVIH1LxejyUYjSXmlC9KNUJW1ULQ&s.jpg" alt="Image 9">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSvxAUcHMtk8BDveGRH1AqSgg7NQeMvsW0iMg&s.jpg" alt="Image 10">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDxmNnWv9risAAua84njstjI9T1Yeu-bJOnw&s.jpg" alt="Image 11">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRgAFKKJNkoaivukyNqE0txqkY9oa_BCReYHw&s.jpg" alt="Image 12">
    </div>
</div>


<?php include '..//pages/footerbar.php'; ?>
</body>
</html>