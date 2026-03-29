<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details</title>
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
  
body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
            background-color: #f9f9f9;
            color: #333;
        }
       h2, h3 {
            color: #0056b3;
        }
        ul {
            padding-left: 20px;
        }
        section {
            margin-bottom: 20px;
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .food-overview {
            background-color: #eaf4fc;
        }
        h4{
    text-align: center;
    font-size: 2.5rem;
    color: blue;
}
  </style>
</head>
<body>
<?php include '..//pages/pagenvbar.php'; ?>
<div class="image-with-background">
    <img src="https://www.lovesrilanka.org/wp-content/uploads/2019/09/FAMILY-FRIENDLY-ADVENTURES_800x520.jpg" alt="Tourism Image">
    <div class="background-overlay"></div>
    <div class="text-overlay">
        <h3>Details</h3>
        <p>Your gateway to a world of adventure and beauty.</p>
    </div>
</div>

<h1>Places to Visit</h1>
<ol>
    <li>Colombo</li>
    <li>Calpitiya</li>
    <li>Hikkaduwa</li>
    <li>Mirissa</li>
    <li>Waligama</li>
    <li>Mathara</li>
    <li>Yala National Park</li>
    
</ol>

<h4>7-Day, 6-Night Tour Itinerary</h4>
    <section class="itinerary">
        <h2>Day 1: Arrival in Colombo</h2>
        <h3>Morning</h3>
        <ul>
            <li>Arrival at Bandaranaike International Airport and transfer to hotel.</li>
            <li>Relax and settle in.</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Sri Lankan rice and curry, fish ambulthiyal (sour fish curry), and coconut sambol.</p>
        <h3>Afternoon</h3>
        <p>Explore Colombo: Galle Face Green, Gangaramaya Temple, and Independence Square.</p>
        <h3>Dinner</h3>
        <p>Cuisine: Sri Lankan-style devilled chicken or fried rice with spicy vegetables.</p>

        <h2>Day 2: Colombo to Kalpitiya</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Hoppers with coconut sambol and spicy dhal curry.</li>
            <li>Travel to Kalpitiya (approx. 4 hours).</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Fresh seafood platter featuring prawns, grilled fish, and calamari.</p>
        <h3>Afternoon</h3>
        <p>Dolphin Watching Tour: Spot dolphins in their natural habitat. Relax at Kalpitiya Beach.</p>
        <h3>Dinner</h3>
        <p>Cuisine: Crab curry with steamed rice and fresh salads.</p>

        <h2>Day 3: Kalpitiya to Hikkaduwa</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Tropical fruit platter with string hoppers and honey.</li>
            <li>Travel to Hikkaduwa (approx. 6 hours).</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Hikkaduwa-style prawns with pol roti and spicy sambol.</p>
        <h3>Afternoon</h3>
        <p>Snorkeling and Glass-Bottom Boat Tour: Explore coral reefs and marine life.</p>
        <h3>Dinner</h3>
        <p>Cuisine: Kottu roti (stir-fried flatbread with vegetables, eggs, and chicken).</p>

        <h2>Day 4: Hikkaduwa to Mirissa</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Egg hoppers with onion sambol (lunu miris).</li>
            <li>Travel to Mirissa (approx. 2 hours).</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Freshly grilled tuna with rice and vegetable curries.</p>
        <h3>Afternoon</h3>
        <p>Whale Watching Tour (seasonal). Relax at Mirissa Beach.</p>
        <h3>Dinner</h3>
        <p>Cuisine: Grilled seafood platter with creamy coconut sauce.</p>

        <h2>Day 5: Mirissa to Weligama and Matara</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Milk rice (kiribath) with bananas and spicy sambol.</li>
            <li>Travel to Weligama (approx. 30 minutes).</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Jackfruit curry with steamed rice and lentil dhal.</p>
        <h3>Afternoon</h3>
        <ul>
            <li>Surf Lessons at Weligama Beach.</li>
            <li>Visit Matara: Parey Dewa (Rock Island) and Matara Fort.</li>
        </ul>
        <h3>Dinner</h3>
        <p>Cuisine: Sri Lankan-style biryani with mutton or chicken and curd salad.</p>

        <h2>Day 6: Matara to Yala National Park</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Coconut roti with dhal curry and lunu miris.</li>
            <li>Travel to Yala National Park (approx. 3.5 hours).</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Sri Lankan rice and curry with chicken, eggplant, and green beans.</p>
        <h3>Afternoon</h3>
        <p>Jeep Safari: Explore Yala National Park to see leopards, elephants, and other wildlife.</p>
        <h3>Dinner</h3>
        <p>Cuisine: Barbecued meats and vegetables with local sauces.</p>

        <h2>Day 7: Yala to Colombo</h2>
        <h3>Morning</h3>
        <ul>
            <li>Breakfast: Tropical smoothie bowl with fresh fruits.</li>
            <li>Travel back to Colombo (approx. 5-6 hours).</li>
        </ul>
        <h3>Lunch</h3>
        <p>Cuisine: Light snacks like vegetable roti and fresh juices during travel.</p>
        <h3>Afternoon</h3>
        <ul>
            <li>Leisure time in Colombo or shopping at Pettah Market.</li>
            <li>Departure from Bandaranaike International Airport.</li>
        </ul>
    </section>

    <section class="food-overview">
        <h2>Food Highlights</h2>
        <ul>
            <li><strong>Breakfasts:</strong> Hoppers, string hoppers, tropical fruits, milk rice, and sambols.</li>
            <li><strong>Lunches and Dinners:</strong> Fresh seafood, rice and curry, kottu roti, pol roti, and biryani.</li>
            <li><strong>Desserts:</strong> Watalappan, curd with treacle, and tropical fruits.</li>
        </ul>
    </section>
    <?php include '..//pages/footerbar.php'; ?>
</body>
</html>