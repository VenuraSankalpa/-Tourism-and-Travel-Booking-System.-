<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalpitiya</title>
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
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/LS_B2_Main-landing-page_1920x700-1.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Welcome to Kalpitiya</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h2><b>Kalpitiya.</b></h2>
<p><b>Kalpitiya (Sinhala: කල්පිටිය, romanized: Kalpiṭiya, Tamil: கற்பிட்டி, romanized: Kaṟpiṭṭi)</b> is a coastal town located in western region of Puttalam District. The Kalpitiya peninsula consists of a total fourteen islands. It is developing as a tourist destination.Records going far back reveal that the peninsula was associated with maritime trade and smuggling escapades since ancient times. It was first colonised by the Portuguese in early 17th Century. The arrival of the Dutch eventually resulted in the ousting of the Portuguese from here and elsewhere in the island. Historical records show that during the Dutch period of the island's colonial history, the northern end of the peninsula was used as a strategic base for a military garrison and naval outpost to monopolise trade supplies to the mainland. A well preserved Dutch-era fort (incorporating an earlier Portuguese-era church) occupied by the Sri Lanka Navy, and a Dutch church remain today. Nearby at Talawila to the south, a vibrant annual festival keeps alive its Portuguese heritage, at the ancient St Anne's church festival, when thousands of Catholic devotees descend upon the tiny village to celebrate St Anne's Day on July 26.[6]</p>
<div class="container">
        <!-- Image Section -->
        <div class="text-left">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/kalpitiya-map.jpg" alt="Tourism Image" width="500" height="400">
        </div>

        <!-- Text Section -->
        <div class="text-right">
            <h2><b>Booking Your Trip</b></h2>
            <p>
            It is now developing as a tourist destination. It has a marine sanctuary with a diversity of habitats ranging from bar reefs, flat coastal plains, saltpans, mangroves swamps, salt marshes and vast sand dune beaches. It provides nursing grounds for many species of fish and crustaceans. The coastal waters are also home to spinner, bottlenose and Indo-Pacific humpback dolphins, whales, sea turtles, and the elusive dugong.[7] The Sri Lankan government has now formulated a master plan for the development of tourism industry here.[8][9]

             Alankuda is a stretch of beach in Kalpitiya that is home to a number of beach hotels.[10] The beach is a starting point for off-shore whale and dolphin watching in Kalpitiya and offers various water related activities which are available from November till the end of April. Alankuda is home to megapods (groups of more than one thousand) of dolphins.[10][11] Hotels and resorts here include Bar Reef Resort, Palagama Beach, Khomba House, Udekki, Dune Towers and Dolphin Beach Resort.[11]
            </p>
        </div>
    </div>



   <div class="sphere-slider">
    <div class="sphere">
        <!-- Images for the Gallery -->
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/06/kalpitiya-map-side.jpg" alt="Image 1">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/05/LSL_B2_Kalpitiya-Lagoon_800x520.jpg" alt="Image 2">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/05/LSL_B2_Kalpitiya-Dutch-Fort_800x520.jpg" alt="Image 3">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/05/LSL_B2_Kudawa-Beach_800x520.jpg"alt="Image 4">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/05/LSL_B2_Wilpattu-National-Park_800x520.jpg" alt="Image 5">
        <img src="https://www.lovesrilanka.org/wp-content/uploads/2020/05/LSL_B2_Uchimunai-Church_800x520.jpg" alt="Image 6">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSloNEXxvXEL301f8VBsAp-3-P78TYgq-jqyw&s.jpg" alt="Image 7">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSC3TdmBPfhQHdQT3hhqNvxBjtcKAfhBVRsZA&s.jpg" alt="Image 8">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTu1js2FmTE0DovGvBTPk0oSLNnMAi0jSd0nA&s.jpg" alt="Image 9">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSPBLDwUVwvUfhL0_x7mLG4aMPgvKIUblPYUA&s.jpg" alt="Image 10">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRiazMn7pwHNzPUd6EYtRxIndLhjnLBajuwDg&s.jpg" alt="Image 11">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRIcGQqqHhvoMIDrIAPts9x50pjdSVBG8fs2w&s.jpg" alt="Image 12">
    </div>
</div>


<?php include '..//pages/footerbar.php'; ?>
</body>
</html>