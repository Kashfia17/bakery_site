<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us | Oven Tales</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        /* Shared Styles from Menu Page */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        body {
            background: #fff7e9; /* Light Beige Background */
            color: #4a2b0f;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        header {
            background: #7b4b13; /* Dark Brown */
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 60px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .logo {
            font-family: "Pacifico", cursive;
            font-size: 30px;
        }
        nav {
            display: flex;
            gap: 25px;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            padding: 5px 0;
            transition: all 0.2s;
        }
        nav a:hover, nav a.active {
            text-decoration: underline;
            border-bottom: 2px solid #fff;
        }

        /* Search Box in Header (UPDATED TO MATCH SINGLE-FIELD DESIGN) */
        .search-container {
            position: relative;
            /* Flex properties removed as it's now a single container */
        }
        .search-box {
            background: #ffffff; 
            border: none;
            padding: 8px 35px 8px 15px; /* Added space on right for icon */
            width: 250px;
            border-radius: 20px; /* Highly rounded corners */
            color: #4a2b0f;
            font-size: 14px;
            outline: none;
        }
        .search-box::placeholder {
            color: #7b4b13;
        }
        .search-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: #7b4b13;
            /* Placeholder icon style matching the image */
            content: '🔍'; 
            /* Using a simple magnified glass icon for placement */
        }
        
        /* --- CONTACT PAGE SPECIFIC STYLES --- */
        .contact-container {
            flex-grow: 1; /* Allows main content to stretch */
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            /* Optimized padding for no scrolling */
            padding: 30px 100px 20px; 
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* Left Section: Text and Info */
        .contact-info-section {
            flex: 1;
            max-width: 500px; 
            padding-right: 40px;
        }

        .contact-info-section h1 {
            font-size: 48px;
            color: #7b4b13;
            margin-bottom: 10px;
        }

        .contact-info-section p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #4a2b0f;
        }
        
        .info-block {
            line-height: 1.5;
            font-size: 16px;
            margin-bottom: 20px;
        }
        
        .info-block strong {
            font-weight: 600;
            color: #7b4b13;
        }

        /* Social Icons */
        .social-icons {
            display: flex;
            flex-direction: row; 
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            display: block;
            width: 30px; 
            height: 30px; 
            overflow: hidden;
        }
        /* Explicitly sizing the image within the container */
        .social-icons a img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* Ensures the whole logo is visible */
        }

        /* Image style */
        .baker-image-section {
            flex-shrink: 0;
            max-width: 480px; 
            flex-basis: 48%; 
            height: auto;
        }
        .baker-image-section img {
            width: 100%;
            height: auto;
            display: block; 
            border-radius: 10px; 
        }

        /* Footer Slogan */
        .footer-slogan {
            text-align: center;
            width: 100%;
            padding: 20px 0;
            font-size: 16px;
            font-style: italic;
            color: #7b4b13;
            margin-top: 30px;
            border-top: 1px solid #d1bfa7;
        }

        /* --- RESPONSIVE DESIGN --- */
        @media (max-width: 1024px) {
            header {
                padding: 15px 20px;
            }
            /* Move search container back into header flow on mobile */
            .search-container {
                position: static;
                transform: none;
                width: auto;
            }
            .search-box {
                width: 150px;
            }
            .contact-container {
                flex-direction: column;
                padding: 30px 20px;
                align-items: center;
                margin-top: 0; /* No extra margin needed now */
            }
            .contact-info-section {
                padding-right: 0;
                max-width: 100%;
                order: 2; 
            }
            .baker-image-section {
                order: 1;
                margin-bottom: 30px;
                max-width: 90%; 
            }
            .contact-info-section h1, .contact-info-section p {
                text-align: center;
            }
            .info-block, .social-icons {
                text-align: center;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 5px;
            }
            .social-icons {
                flex-direction: row; 
                justify-content: center;
            }
        }
        
    </style>
</head>

<body>

<header>
    <div class="logo">Oven Tales</div>
    
    <!-- UPDATED HTML STRUCTURE FOR SEARCH BOX -->
    <div class="search-container">
        <input type="text" placeholder="Search..." class="search-box">
        <span class="search-icon">🔍</span>
    </div>

    <nav>
        <a href="home.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="contact.php" class="active">Contact</a>
        <a href="about.php?guest=true">About</a>
    </nav>
</header>

<main class="contact-container">
    <div class="contact-info-section">
        <h1>Get in Touch!</h1>
        <p>Questions, feedback, or just want to say hi?</p>
        
        <div class="info-block">
            <p><strong>Our location:</strong> abc</p>
            <p><strong>Sun-Th:</strong> 9:00 AM – 9:00 PM</p>
            <p><strong>Fri-Sat:</strong> 10:00 AM – 8:00 PM</p>
            <p><strong>Phone:</strong> 12345678910</p>
            <p><strong>Email:</strong> ovenTales.com</p>
        </div>

        <div class="social-icons">
            <!-- Logo images now reliably sized by CSS -->
            <a href="#" aria-label="Facebook"><img src="img/facebook.png" alt="Facebook Logo"></a> 
            <a href="#" aria-label="Instagram"><img src="img/insta.png" alt="Instagram Logo"></a>
            <a href="#" aria-label="Black Icon"><img src="img/threads.png" alt="Black Social Media Logo"></a>
        </div>
    </div>

    <div class="baker-image-section">
        <!-- Baker image is now larger -->
        <img src="img/baker2.png" alt="Friendly Baker Stirring Batter">
    </div>
</main>

<div class="footer-slogan">
    Baked fresh. Served warm. Made with love.
</div>

</body>
</html>
