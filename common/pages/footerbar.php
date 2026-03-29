<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Bar</title>
    <style>
        /* General Footer Styling */
        .footer {
            background-color: #2c2c2c;
            color: #ddd;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
        }

        .footer .container {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* Four columns */
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section {
            text-align: left;
        }

        .footer-section h3 {
            color: #fff;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .footer-section p {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
        }

        .footer-section ul li {
            margin-bottom: 10px;
            color: #aaa;
            cursor: default;
        }

        .footer-section ul li:hover {
            color: #00d1b2;
        }

        /* Image Grid Styling */
        .image-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .image-grid img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            transition: transform 0.3s ease;
        }

        .image-grid img:hover {
            transform: scale(1.05);
        }

        /* Social Icons Styling */
        .social-icons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .social-icons .icon {
            background-color: #444;
            color: #ddd;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .social-icons .icon:hover {
            background-color: #00d1b2;
            color: #fff;
            transform: scale(1.1);
        }

        /* Footer Bottom Styling */
        .footer-bottom {
    margin-top: 20px;
    font-size: 14px;
    color: #aaa;
    display: flex; /* Use flexbox to center content */
    justify-content: center; /* Centers horizontally */
    align-items: center; /* Centers vertically */
    width: 100%; /* Ensure the element takes full width */
    clear: both; /* Clears any floats */
    padding: 10px 0; /* Optional: Adds spacing around the text */
}

        

        /* Responsive Design */
        @media (max-width: 768px) {
            .footer .container {
                grid-template-columns: repeat(2, 1fr); /* Two columns for tablets */
            }
        }

        @media (max-width: 480px) {
            .footer .container {
                grid-template-columns: 1fr; /* Single column for mobile */
            }
        }
    </style>
</head>
<body>
<footer class="footer">
    <div class="container">
        <!-- Section 1: Travel Information -->
        <div class="footer-section">
            <h3>Sri Lanka Travel</h3>
            <p>
                Sri Lanka tourism offers a vibrant mix of culture, nature, and adventure. As a travel agent, we provide tailored itineraries, ensuring you experience the island's best. Sri Lanka is a Very Beautiful Island.
            </p>
            <ul>
                <li>Call us: 0718877033</li>
                <li>Call us: 0762029938</li>
                <li>Privacy</li>
                <li>Service</li>
            </ul>
        </div>

        <!-- Section 2: Tour Packages -->
        <div class="footer-section">
            <h3>Tour Packages</h3>
            <div class="image-grid">
                <img src="https://srilankatravelandtourism.com/wp-content/uploads/2024/06/14-Days-Sri-Lanka-Adventure-and-Nature-Tour-150x150.jpg" alt="Tour Package 1">
                <img src="https://srilankatravelandtourism.com/wp-content/uploads/2024/06/sri-lanka-10-days-itinerary-150x150.jpg" alt="Tour Package 2">
                <img src="https://srilankatravelandtourism.com/wp-content/uploads/2024/06/Sri-Lanka-Travel-Agent-150x150.jpg" alt="Tour Package 3">
                <img src="https://srilankatravelandtourism.com/wp-content/uploads/2024/05/Sri-Lanka-Car-Hire-150x150.jpg" alt="Tour Package 4">
            </div>
        </div>

        <!-- Section 3: Social Media Links -->
        <div class="footer-section">
            <h3>Social Media</h3>
            <p>
                Follow us to get the latest updates about tour packages and offers via social media. Connect with the best travel agent in Sri Lanka to explore this beautiful island. We will ensure your safety. Come join us!
            </p>
            <div class="social-icons">
                <div class="icon">Facebook</div>
                <div class="icon">Instagram</div>
                <div class="icon">LinkedIn</div>
                <div class="icon">YouTube</div>
            </div>
        </div>

        <!-- Section 4: Useful Links -->
        <div class="footer-section">
            <h3>Sri Lanka Tourism</h3>
            <p>Sri Lanka is one of the leading romantic destinations in the whole world.</p>
            <ul>
                <li>Elephant Orphanage Sri Lanka</li>
                <li>Sri Lanka Safari Tours</li>
                <li>Sri Lanka Whale Watching</li>
                <li>Sri Lanka Yala</li>
                <li>Sri Lanka Colombo</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <span id="year"></span> Sri Lanka Tourism. All rights reserved.</p>
    </div>
</footer>
<script>
    // Add the current year in the footer
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('year').textContent = new Date().getFullYear();
    });
</script>
</body>
</html>
