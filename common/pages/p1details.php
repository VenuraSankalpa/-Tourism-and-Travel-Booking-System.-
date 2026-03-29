<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>details</title>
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



/* General Styles for the Page */
body {
    font-family: 'Roboto', sans-serif;
    background-color: #f9fafb;
    color: #444;
    margin: 0;
    padding: 0;
}

/* Styling the h1 */
h1 {
    text-align: center;
    font-size: 2.5rem;
    color: #003580;
    margin-top: 30px;
}

/* Ordered List Styling */
ol {
    margin: 20px auto;
    padding-left: 20px;
    max-width: 600px;
}

/* List Items Styling */
ol li {
    font-size: 1.25rem;
    color: #555;
    margin: 10px 0;
    list-style-type: disc;
}


h4{
    text-align: center;
    font-size: 2.5rem;
    color: blue;
}

body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }
        h2 {
            color:  #0056b3;
        }
        h3 {
            color: #0056b3;
        }
        ul {
            margin-left: 20px;
            list-style-type: disc;
        }
        p {
            margin: 10px 0;
        }
        .section {
            margin-bottom: 30px;
        }
        .food-overview {
            background-color: #eaf4fc;
        }
    </style>
</head>
<body>
<?php include '..//pages/pagenvbar.php'; ?>


<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/backpacking-solo_800x520.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Details</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>


<h1>Places to Visit</h1>
<ol>
    <li>Colombo</li>
    <li>Anuradhapura</li>
    <li>Trincomalee</li>
    <li>Sigiriya</li>
    <li>Polonnaruwa</li>
</ol>
<h4>5-Day, 4-Night Tour: Colombo, Anuradhapura, Trincomalee, Sigiriya, Polonnaruwa</h4>

<section class="itinerary">
        <h2>Day 1: Arrival in Colombo</h2>
        <h3>Morning</h3>
        <ul>
            <li>Arrive in Colombo: Pick up from Bandaranaike International Airport.</li>
            <li>Check-in to hotel: Relax and settle in.</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Sri Lankan traditional rice and curry, fish curry, and papadums.</p>
        <h3>Afternoon</h3>
        <p>Visit to Colombo: Explore landmarks such as Galle Face Green, Gangaramaya Temple, and the Colombo National Museum.</p>
        <h3>Dinner</h3>
        <p>Cuisine: Sri Lankan mixed rice with seafood, chicken, or vegetarian dishes.</p>

        <h2>Day 2: Colombo to Anuradhapura</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Fresh tropical fruits, hoppers, and egg curry.</li>
            <li>Travel to Anuradhapura: Depart for the ancient city (approx. 4-5 hours drive).</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Local rice and curry.</p>
        <h3>Afternoon</h3>
        <p>Explore Anuradhapura: Visit sacred sites like the Sri Maha Bodhi Tree, Ruwanwelisaya Stupa, and Abhayagiri Monastery.</p>
        <h3>Dinner</h3>
        <p>Cuisine: Sri Lankan style kottu roti (chopped flatbread stir-fried with vegetables, meat, and eggs).</p>

        <h2>Day 3: Anuradhapura to Trincomalee</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Traditional Sri Lankan breakfast (string hoppers with coconut sambol and dhal curry).</li>
            <li>Travel to Trincomalee: Depart for the coastal city (approx. 2-3 hours drive).</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Grilled fish with rice and local vegetables.</p>
        <h3>Afternoon</h3>
        <p>Explore Trincomalee: Visit Nilaveli Beach, Koneswaram Temple, and the Fort Frederick.</p>
        <h3>Dinner</h3>
        <p>Cuisine: Sri Lankan seafood platter with prawns, crab, and calamari.</p>

        <h2>Day 4: Trincomalee to Sigiriya & Polonnaruwa</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Coconut roti with sambol and curry.</li>
            <li>Travel to Sigiriya: Depart for Sigiriya (approx. 2 hours).</li>
            <li>Visit Sigiriya Rock Fortress: Climb the rock fortress, explore the gardens, and take in panoramic views.</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Sri Lankan-style curry with rice (mixed vegetable curry, chicken curry, and dhal).</p>
        <h3>Afternoon</h3>
        <ul>
            <li>Travel to Polonnaruwa: Depart for Polonnaruwa (approx. 1-hour drive).</li>
            <li>Explore Polonnaruwa: Visit the ancient ruins of Polonnaruwa, including Gal Vihara and the Royal Palace.</li>
        </ul>
        <h3>Dinner</h3>
        <p>Cuisine: Traditional Sri Lankan meal with rice, chicken, and a variety of curries.</p>

        <h2>Day 5: Return to Colombo</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: A Sri Lankan breakfast with pancakes, honey, and tropical fruit.</li>
            <li>Leisure time: Relax at the hotel or do last-minute shopping.</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Sri Lankan rice and curry.</p>
        <h3>Afternoon</h3>
        <ul>
            <li>Return to Colombo: Travel back to Colombo.</li>
            <li>Departure: Drop off at the airport for the flight back.</li>
        </ul>
    </section>

    <section class="food-overview">
        <h2>Food Overview</h2>
        <p>Throughout the 5 days, you'll enjoy Sri Lankan cuisine with a mix of rice and curry, hoppers, string hoppers, roti, and traditional seafood dishes. Here's a summary of typical meals:</p>
        <ul>
            <li><strong>Sri Lankan Rice and Curry:</strong> A variety of curries served with rice (vegetables, chicken, fish, or beef).</li>
            <li><strong>Hoppers:</strong> A crispy bowl-shaped pancake made from rice flour, often served with curry or egg.</li>
            <li><strong>Kottu Roti:</strong> Chopped flatbread stir-fried with vegetables, meat, or eggs.</li>
            <li><strong>Seafood:</strong> Fresh seafood dishes like grilled fish, prawns, and crab.</li>
            <li><strong>Coconut Roti and Sambol:</strong> A local bread made with coconut, served with a spicy sambol.</li>
            <li><strong>Traditional Desserts:</strong> Watalappan (a coconut custard) or Curd and Treacle (a traditional dessert with yogurt and palm treacle).</li>
        </ul>
    </section>
<?php include '..//pages/footerbar.php'; ?>
</body>
</html>