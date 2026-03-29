<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Visit Sri Lanka Tours</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding-top: 120px; 
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #f0f8f5; 
        }

        
        .container {
            position: fixed; 
            top: 0;
            width: 100%;
            max-width: 1500px;
            border: 3px solid #29b473;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #e0f2e0;
            background-image: url('https://visitsrilankatours.com/images/header-bg.jpg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            box-sizing: border-box;
            z-index: 1000; 
        }

        
        #header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        
        #header-logo img {
            height: 60px;
        }

        
        .slogan {
            font-size: 1.1em;
            font-weight: bold;
            color: #444;
            text-align: center;
            flex-grow: 1;
        }

        
        .inline-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 8px;
            align-items: center;
            text-align: center;
        }

        
        .inline-section img, .clock, #google_translate_element {
            vertical-align: middle;
        }

        
        .clock {
            font-weight: bold;
            color: #333;
        }

        
        #google_translate_element {
            display: inline-block;
        }



.bottom-navbar {
    display: flex;
    justify-content: center; 
    align-items: center;
    background-color: #e0f2e0;
    color: black; 
    padding: 10px 20px;
    position: fixed;
    top: 100px; 
    width: 100%;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); 
    z-index: 1000;
}


.navbar-item {
    margin: 0 15px;
    text-align: center;
    flex: 1;
}


.navbar-item a {
    color: black; 
    text-decoration: none;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column; 
}


.navbar-item img {
    margin-bottom: 5px;
    width: 24px;
    height: 24px;
}


.navbar-subtext {
    font-size: 0.75em;
    color: #333; 
    margin-top: 2px;
}


@media (max-width: 600px) {
    .navbar-item {
        margin: 0 5px; 
    }
    .navbar-item a {
        font-size: 0.85em; 
    }
}

    </style>
</head>
<body>

    
    <div class="container">
        
        <div id="header">
            <div id="header-logo">
                <img src="https://visitsrilankatours.com/images/header-logo.png" alt="Visit Sri Lanka logo">
            </div>

            <div class="slogan">Magical journey to miracle Isle.<br>Visit SL Travels Welcomes you to Sri Lanka</div>

            
            <div class="inline-section">
                <div>
                    <img src="https://visitsrilankatours.com/images/social/icon-whatsapp.png" width="20" alt="WhatsApp Icon">
                    <span>+94(71)8877033</span>
                </div>

                
                <span class="clock" id="clock"></span>

                
                <div id="google_translate_element"></div>
            </div>
        </div>
    </div>

    
    <script>
        function updateClock() {
            const now = new Date();
            const options = { 
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true 
            };
            const timeString = now.toLocaleTimeString('en-US', options);
            const dateString = now.toLocaleDateString('en-US', { 
                day: 'numeric', month: 'long', year: 'numeric' 
            });
            
            document.getElementById('clock').textContent = `${timeString}, ${dateString}`;
        }
        setInterval(updateClock, 1000);
    </script>
  
<div class="bottom-navbar">
    
    <div class="navbar-item">
        <a href="http://localhost/myprojecttourisum/index.php">Home</a>
        <div class="navbar-subtext">Welcome to our home page</div>
    </div>

    
    <div class="navbar-item">
        <a href="http://localhost/myprojecttourisum/common/pages/register.php">Register</a>
        <div class="navbar-subtext">Create an account</div>
    </div>

    
    <div class="navbar-item">
        <a href="http://localhost/myprojecttourisum/common/pages/login.php">Login</a>
        <div class="navbar-subtext">Sign in to your account</div>
    </div>
</div>


</body>
</html>
</body>
</html>
