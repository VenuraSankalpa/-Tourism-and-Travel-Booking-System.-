<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kandy</title>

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
    <img src="http://www.kandy.mc.gov.lk/images/slider/sliderimg112.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Welcome to Kandy</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h2><b>Kandy.</b></h2>
<p><b>Kandy Sinhala: මහනුවර Mahanuwara, pronouncedⓘ [mahanuʋərə]; Tamil: கண்டி Kandy,</b> is a major city located in the Central Province of Sri Lanka. It was the last capital of the Sinhalese monarchy from 1469 to 1818, under the Kingdom of Kandy.[1] The city is situated in the midst of hills in the Kandy plateau, which crosses an area of tropical plantations, mainly tea. Kandy is both an administrative and religious city and the capital of the Central Province. Kandy is the home of the Temple of the Tooth Relic (Sri Dalada Maligawa), one of the most sacred places of worship in the Buddhist world. It was declared a World Heritage Site by UNESCO in 1988.[2] Historically the local Buddhist rulers resisted Portuguese, Dutch, and British colonial expansion and occupation.</p>
<div class="container">
        <!-- Image Section -->
        <div class="text-left">
            <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/Kandy-Map.jpg" alt="Tourism Image" width="500" height="400">
        </div>

        <!-- Text Section -->
        <div class="text-right">
            <h2><b>Booking Your Trip</b></h2>
            <p>
            Travel to Kandy and explore the last monarchical kingdom of Sri Lanka. A bustling town cradled between towering mountains of lush forest and acres of tea in the central highlands. Kandy is home to the sacred Temple of the Tooth Relic, a UNESCO World Heritage Site. There are a variety of things to do and places to visit in and around Kandy from scenic strolls through Udawatte Kele Forest Sanctuary and Peradeniya Botanical Gardens to witnessing splendid cultural performances and religious parades.
            </p>
        </div>
    </div>



   <div class="sphere-slider">
    <div class="sphere">
        <!-- Images for the Gallery -->
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR0uN7Hr7NKJLGEwfFycEsZPcevQBX-tuVZgQ&s.jpg" alt="Image 1">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTeIYoXmOvBXZ0BbeI29u1FA4p017AL5Tcmfw&s.jpg" alt="Image 2">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcStAC7QiF07R6CyLDHGFFgRyawV4s-JBnrEPA&s.jpg" alt="Image 3">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT8NLgU4ZK3EnT-G-UOTJm3lc_cZqyGjDP9nQ&s.jpg" alt="Image 4">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTB2FP5CLM61fg4WJahsbFEAE2zN0wZY9cB3A&s.jpg" alt="Image 5">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTB2FP5CLM61fg4WJahsbFEAE2zN0wZY9cB3A&s.jpg" alt="Image 6">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNGf_6v3NSnVUTYWmHhaKFjDyYW8lSzpL76w&s.jpg" alt="Image 7">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS6CiT6YO4ZpqUtSL5EUgxSzGlUGi2CtkP1hw&s.jpg" alt="Image 8">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSX1iCNzTLF7OFZt_wsCkV-hKEazKL72hCa1g&s.jpg" alt="Image 9">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVP_DJWGQ3GuVZLe4YGrm3MvOd7hjR2QiDDg&s.jpg" alt="Image 10">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTh9JnQ51d9fKy9KLq-rnUajMeH4mahI572gg&s.jpg" alt="Image 11">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTYK8gkjJHKVusJOAqbPDtFPwTgfqcdPn563g&s.jpg" alt="Image 12">
    </div>
</div>


<?php include '..//pages/footerbar.php'; ?>
</body>
</html>