<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozy Navigation Bar</title>
    <!-- We'll keep the Poppins and Pacifico fonts you used/need -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ---------- GLOBAL ---------- */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html,body { height: 100%; }
        body {
            font-family: "Poppins", sans-serif;
            background: #fff7e9; /* page cream background */
            color: #4a2b0f;
            -webkit-font-smoothing:antialiased;
        }

        /* ---------- HEADER ---------- */
        /* container header */
        .header {
            background: #7b4b13; /* rich brown */
            color: #fff;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
            padding: 14px 60px;
            display: flex;
            align-items: center;
            gap: 24px;
            justify-content: space-between;
        }

        /* left: logo */
        .header-left {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }
        .logo {
            font-family: "Pacifico", cursive;
            font-size: 34px;
            color: #F7EBD3;
            letter-spacing: 0.4px;
            text-shadow: none;
            text-decoration: none; 
            font-weight: 500;
        }

        /* center: search (fixes applied here) */
        .header-center {
            flex: 1;
            display: flex;
            /* FIX 1: Align search box to the left side of the center container */
            justify-content: flex-start; 
        }

        .search-box {
            /* NEW FIX: Setting a constrained width to shorten it slightly */
            max-width: 600px; 
            width: 100%;
            
            display: flex;
            align-items: center;
            /* FIX 3: Reduce gap between icon and input */
            gap: 10px; 
            background: #fff;
            border-radius: 999px; /* pill */
            padding: 8px 14px; /* Slightly adjusted padding for the pill shape */
            box-shadow: inset 0 1px 0 rgba(0,0,0,0.04);
            border: 1px solid rgba(0,0,0,0.06);
        }

        /* FIX 4: Correctly style the SVG icon */
        .search-box .icon-svg {
            width: 20px;
            height: 20px;
            color: #7b4b13; /* Use the header's brown color for the icon */
        }

        .search-box input {
            border: none;
            outline: none;
            font-size: 15px;
            width: 100%;
            background: transparent;
            color: #333;
            /* FIX 5: Reduce vertical padding for a tighter look */
            padding: 6px 4px; 
        }
        
        /* right: nav links */
        .header-right {
            display: flex;
            align-items: center;
            gap: 22px;
            white-space: nowrap;
        }

        .header-right a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            padding: 6px 4px;
            transition: color .18s, transform .12s;
        }

        .header-right a:hover { color: #ffdca6; transform: translateY(-2px); }

        .header-right a.active { text-decoration: underline; text-underline-offset: 5px; font-weight:600; }

        /* ---------- MAIN CONTENT (Styling for placeholder main area) ---------- */
        main {
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 80px 60px;
        }
        .welcome-text, .hero-image {
            max-width: 45%;
        }
        .welcome-text h1 {
            font-size: 48px;
            color: #4a2b0f;
        }
        .hero-image img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 980px) {
            .header { padding: 14px 36px; }
            .logo { font-size: 32px; }
            /* Apply a max-width on smaller screens to prevent overcrowding */
            .search-box { max-width: 400px; } 
            .header-right a { font-size: 15px; gap: 12px; }
        }

        @media (max-width: 720px) {
            .header { flex-direction: column; align-items: stretch; gap: 12px; padding: 12px 20px; text-align: center; }
            .header-left { justify-content: center; }
            .header-center { order: 3; }
            .header-right { order: 2; justify-content: center; gap: 14px; flex-wrap: wrap; }
            /* Allow search box to be full width on mobile */
            .search-box { max-width: 100%; width: 100%; } 
            main { flex-direction: column; padding: 30px 20px; text-align: center; }
            .welcome-text, .hero-image { max-width: 100%; }
        }
    </style>
</head>
<body>

    <header class="header">
        <!-- 1. Left: Logo -->
        <div class="header-left">
            <a href="#" class="logo">Oven Tales</a>
        </div>
       

        <!-- 3. Right: Nav Links -->
        <nav class="header-right">
            <a href="home.php"class="active">Home</a>
            <a href="menu.php">Menu</a>
            <a href="contact.php">Contact</a>
            <a href="about.php?guest=true">About</a> 
           
        </nav>
    </header>
    
    <main>
        <div class="welcome-text">
            <h1>Welcome to Oven Tales</h1>
            <p>Hey Sweet Tooth! Your dessert adventure starts here — fresh, warm, and made with love.</p>
        </div>
        <div class="hero-image">
            <!-- Placeholder for content/image -->
            <img src="img/home-image.png" alt="Placeholder Bakery Image">
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Oven Tales Bakery. All rights reserved.</p>
    </footer>

</body>
</html>
