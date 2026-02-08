<?php
// Start the session to simulate a logged-in user
session_start();

// --- Database Configuration ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bakerydb";

$subscription_message = "";
$is_user_subscribed = false;
$premium_data = [];
$current_user_id = 1; // Default ID for testing.

// --- FIX: Logic to Simulate Non-Subscribed User (for demonstration) ---
// If 'guest=true' is in the URL (e.g., about.php?guest=true), we treat the user as unsubscribed.
if (isset($_GET['guest']) && $_GET['guest'] == 'true') {
    $current_user_id = null; // Set user ID to null to force a non-subscribed state.
} 
// ----------------------------------------------------------------------


// --- Database Connection & Status Check ---
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    // Fatal error for connection failure
    die("Database connection failed: " . $conn->connect_error);
}

// Function to check subscription status
function check_subscription($conn, $user_id) {
    // If user_id is null (simulating a guest), they are not subscribed.
    if ($user_id === null) {
        return false;
    }

    $sql = "SELECT subscription_plan FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($plan);
        $stmt->fetch();
        $stmt->close();
        // Return true if a plan was fetched and it is not null or empty
        return !empty($plan);
    }
    return false;
}

// Function to fetch premium item data (Reviews & Nutrition)
function fetch_premium_data($conn) {
    $data = [];
    
    // 1. Get all items with their nutritional info
    $sql_items = "SELECT name, nutrition_info FROM items";
    $result_items = $conn->query($sql_items);
    
    if ($result_items) {
        while ($item = $result_items->fetch_assoc()) {
            $product_name = $item['name'];
            $data[$product_name] = [
                'nutrition_info' => $item['nutrition_info'], 
                'reviews' => []
            ];
        }
    }
    
    // 2. Get all reviews
    $sql_reviews = "SELECT user_name, rating, review_text, created_at, product_name FROM reviews ORDER BY product_name, created_at DESC";
    $result_reviews = $conn->query($sql_reviews);

    if ($result_reviews) {
        while ($review = $result_reviews->fetch_assoc()) {
            $product_name = $review['product_name'];
            
            // Assign review to existing product or create a new block for uncataloged items
            if (isset($data[$product_name])) {
                $data[$product_name]['reviews'][] = $review; 
            } else {
                // If a review exists for an item not in the 'items' table, create a placeholder
                $data[$product_name] = [
                    'nutrition_info' => 'N/A - Item not cataloged.',
                    'reviews' => [$review] 
                ];
            }
        }
    }
    
    return $data;
}


// --- Handle Subscription ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['subscription_plan'])) {
    
    // Check if we are simulating a guest before allowing subscription update
    if ($current_user_id === null) {
        $subscription_message = "❌ Error: Cannot subscribe as a guest user (ID is null).";
    } else {
        $plan = $conn->real_escape_string($_POST['subscription_plan']);
        
        // UPDATE the user's subscription plan
        $sql = "UPDATE users SET subscription_plan = ? WHERE id = ?"; 
        $stmt = $conn->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("si", $plan, $current_user_id);
            if ($stmt->execute()) {
                $subscription_message = "You have successfully subscribed to the " . htmlspecialchars($plan) . "!";
                // Redirect to prevent form resubmission on refresh
                header("Location: about.php?status=" . urlencode($subscription_message));
                exit(); 
            } else {
                $subscription_message = "Error subscribing or updating plan: " . $stmt->error;
            }
            $stmt->close();
        } else {
           $subscription_message = "Error preparing subscription statement: " . $conn->error;
        }
    }
}

// Check for redirected message
if (isset($_GET['status'])) {
    $subscription_message = htmlspecialchars($_GET['status']);
}

// --- Final Status Check and Data Fetch ---
$is_user_subscribed = check_subscription($conn, $current_user_id);

if ($is_user_subscribed) {
    $premium_data = fetch_premium_data($conn);
}


$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Oven Tales - About</title>

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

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
.header {
    background: #7b4b13; 
    color: #fff;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    padding: 14px 60px;
    display: flex;
    align-items: center;
    gap: 24px;
    justify-content: space-between;
}
.header-left {
    display: flex;
    align-items: center;
    gap: 18px;
    min-width: 0;
}
.logo {
    font-family: "Pacifico", cursive;
    font-size: 34px; 
    color: #fff;
    letter-spacing: 0.4px;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
}
.header-center {
    flex: 1;
    display: flex;
    justify-content: center;
}
.search-box {
    width: 100%;
    max-width: 480px; 
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border-radius: 999px; 
    padding: 8px 14px;
    box-shadow: inset 0 1px 0 rgba(0,0,0,0.04);
    border: 1px solid rgba(0,0,0,0.06);
}
.search-box .icon {
    font-size: 18px;
    color: #7b4b13;
    transform: scaleX(-1);
}
.search-box input {
    border: none;
    outline: none;
    font-size: 15px;
    width: 100%;
    background: transparent;
    color: #333;
    padding: 6px 4px;
}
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

/* ---------- MAIN CONTENT ---------- */
.main-content {
    display: flex;
    justify-content: space-between;
    background-color: white;
    border-radius: 10px;
    max-width: 1200px;
    margin: 60px auto;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.about-section, .join-section {
    padding: 50px;
    width: 50%;
}

.about-section { border-right: 1px solid #eee; }

h1 { font-size: 42px; color: #3a2e24; margin-bottom: 20px; }
p { font-size: 18px; line-height: 1.6; color: #555; margin-bottom: 20px; }

ul { list-style: none; padding: 0; }
ul li { position: relative; margin-bottom: 12px; padding-left: 20px; }
ul li::before { content: "•"; color: #a0522d; position: absolute; left: 0; }

h2 { color: #7b4c1a; font-size: 30px; margin-bottom: 20px; }
.plan-details div { margin-bottom: 15px; font-size: 17px; color: #333; }

/* Buttons */
.subscribe-button {
    background-color: #a0522d;
    color: white;
    border: none;
    padding: 15px 30px;
    font-size: 18px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.22s;
    margin-top: 10px;
}
.subscribe-button:hover { background-color: #7b4c1a; transform: translateY(-2px); }

/* success message */
.success-message {
    color: #7b4c1a;
    background-color: #fcefdc;
    border: 2px solid #7b4c1a;
    padding: 15px;
    border-radius: 8px;
    font-weight: bold;
    margin-top: 20px;
}

/* MODAL */
.modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
.modal-content { background:#fff; margin:8% auto; padding: 28px; width: 92%; max-width: 420px; border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.18); }
.modal-content label { display:block; margin-bottom:12px; padding:10px; border-radius:6px; border:1px solid #eee; cursor: pointer;} /* Added cursor */
.modal-content label:hover { background: #fcfcfc; border-color: #a0522d; } /* Added hover effect */
.modal-content input[type="radio"] { margin-right: 10px; } /* Space the radio button */
.modal-subscribe { background:#a0522d; color:#fff; padding:10px 14px; border-radius:6px; border:none; cursor:pointer; font-size: 16px; margin-top: 10px; transition: background-color 0.2s;}
.modal-subscribe:hover { background: #7b4c1a; }

/* NEW STYLE: Premium Content Section */
.premium-content-section {
    max-width: 1200px;
    margin: 40px auto; 
    padding: 20px; 
    background: white; 
    border-radius: 10px; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}
.premium-content-section h2 {
    color: #a0522d;
    border-bottom: 2px solid #f0e0d0;
    padding-bottom: 10px;
    margin-bottom: 20px;
}
.product-insight {
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 25px;
    background: #fdfaf5;
}
.product-insight h3 {
    color: #7b4c1a;
    margin-bottom: 15px;
    font-size: 24px;
}
.review-list {
    max-height: 250px; 
    overflow-y: auto; 
    padding-right: 15px;
}
.review-item {
    border-left: 3px solid #a0522d;
    padding-left: 10px;
    margin-bottom: 10px;
    background: #fff;
    padding: 10px;
    border-radius: 4px;
}
.rating-stars {
    color: #f7a040;
}


/* ---------- RESPONSIVE ---------- */
@media (max-width: 980px) {
    .header { padding: 14px 36px; }
    .logo { font-size: 32px; }
    .search-box { max-width: 360px; }
    .header-right a { font-size: 15px; gap: 12px; }
    .main-content { margin: 40px 20px; max-width: calc(100% - 40px); }
    .premium-content-section { margin: 40px 20px; max-width: calc(100% - 40px); }
}

@media (max-width: 720px) {
    .header { flex-direction: column; align-items: stretch; gap: 12px; padding: 12px 20px; text-align: center; }
    .header-left { justify-content: center; }
    .header-center { order: 3; }
    .header-right { order: 2; justify-content: center; gap: 14px; flex-wrap: wrap; }
    .search-box { max-width: 100%; width: 100%; padding: 8px 14px; }
    .main-content { flex-direction: column; }
    .about-section, .join-section { width: 100%; padding: 28px; border-right: none; }
}
</style>
</head>
<body>

<header class="header" role="banner">
    <div class="header-left">
        <div class="logo">Oven Tales</div>
    </div>

    <div class="header-center">
        <div class="search-box" role="search" aria-label="Site Search">
            <span class="icon" aria-hidden="true">&#x1F50D;</span>
            <input type="search" placeholder="Search..." aria-label="Search">
        </div>
    </div>

    <div class="header-right" role="navigation" aria-label="Main Navigation">
        <a href="home.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="contact.php">Contact</a>
        <a href="about.php" class="active">About</a>
    </div>
</header>

<main class="main-content">
    <section class="about-section">
        <h1>Baked with Love, Shared with Joy</h1>
        <p>Oven Tales began with a simple dream — to fill every home with the warmth of fresh, homemade treats.</p>
        <ul>
            <li>Freshly Baked Daily – Only the finest ingredients.</li>
            <li>Handcrafted Recipes – Made with traditional methods and love.</li>
            <li>Custom Orders – Personalized cakes for every occasion.</li>
            <li>Eco-Friendly Packaging – Sweet on the planet too.</li>
        </ul>
    </section>

    <section class="join-section">
        <h2>Join the Oven Tales Family!</h2>
        <p>Never miss a treat — get your favorites delivered fresh every week or month!</p>

        <div class="plan-details">
            <div>🍰 Weekly Bliss Box – ৳150/week</div>
            <div>🎂 Monthly Treat Box – ৳400/month</div>
            <div>🎁 Surprise Box – ৳450/box</div>
        </div>

        <button class="subscribe-button" id="openModalBtn" <?php echo $is_user_subscribed ? 'disabled' : ''; ?>>
            <?php echo $is_user_subscribed ? 'Subscribed!' : 'Subscribe now!'; ?>
        </button>

        <?php if (!empty($subscription_message)): ?>
            <div class="success-message"><?php echo $subscription_message; ?></div>
        <?php endif; ?>
    </section>
</main>

<?php 
// --------------------------------------------------------------------------------
// PREMIUM CONTENT SECTION - ONLY SHOWN IF $is_user_subscribed IS TRUE
// --------------------------------------------------------------------------------
if ($is_user_subscribed): 
?>
<section class="premium-content-section" aria-live="polite">
    <h2>Subscriber Exclusive: Item Insights 🌟</h2>
    
    <?php if (!empty($premium_data)): ?>
        <?php foreach ($premium_data as $product_name => $data): ?>
            <div class="product-insight">
                <h3><?php echo htmlspecialchars($product_name); ?></h3>
                
                <p style="font-weight: 600; color: #3a2e24;">Nutritional Information:</p>
                <p style="margin-left: 15px; font-style: italic; color: #555; margin-bottom: 15px;">
                    <?php 
                    // Use nl2br to format multiline nutritional info from the textarea
                    echo empty($data['nutrition_info']) ? "N/A" : nl2br(htmlspecialchars($data['nutrition_info'])); 
                    ?>
                </p>
                
                <?php if (!empty($data['reviews'])): ?>
                    <h4 style="color: #7b4c1a; margin-bottom: 10px; border-top: 1px solid #f0e0d0; padding-top: 15px;">
                        Customer Reviews (<?php echo count($data['reviews']); ?>)
                    </h4>
                    
                    <div class="review-list">
                        <?php foreach ($data['reviews'] as $review): ?>
                            <div class="review-item">
                                <p style="margin: 0; font-weight: 500; color: #4a2b0f;">
                                    <?php echo htmlspecialchars($review['user_name']); ?>: 
                                    <span class="rating-stars" aria-label="Rating: <?php echo $review['rating']; ?> out of 5 stars">
                                        <?php for($i=0; $i < (int)$review['rating']; $i++) echo '★'; ?>
                                        <?php for($i=(int)$review['rating']; $i < 5; $i++) echo '☆'; ?>
                                    </span>
                                </p>
                                <p style="margin: 5px 0 0 0; font-size: 15px; color: #666;"><?php echo htmlspecialchars($review['review_text']); ?></p>
                                <small style="display: block; text-align: right; color: #999; font-size: 12px;"><?php echo date("M d, Y", strtotime($review['created_at'])); ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #666; margin-top: 15px;">No customer reviews available for this item yet.</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No premium item data available yet. Please check your **items** and **reviews** tables.</p>
    <?php endif; ?>
</section>
<?php else: ?>
<div style="max-width: 1200px; margin: 40px auto; padding: 25px; background: #fcefdc; border-radius: 10px; text-align: center; border: 1px solid #a0522d; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
    <p style="color: #7b4c1a; font-weight: bold; margin: 0; font-size: 1.1em;">
        Subscribe today to unlock exclusive access to product reviews, customer ratings, and detailed nutritional information! 🔒
    </p>
</div>
<?php endif; ?>

<div id="subscriptionModal" class="modal" aria-hidden="true">
    <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="subModalTitle">
        <span class="close-button" id="closeModalBtn" style="float:right;cursor:pointer;font-size:20px">&times;</span>
        <h3 id="subModalTitle" style="color:#7b4c1a;margin-top:0">Select Your Subscription Plan</h3>
        <form action="about.php" method="POST">
            <label><input type="radio" name="subscription_plan" value="Weekly Bliss Box" required> Weekly Bliss Box (৳150/week)</label>
            <label><input type="radio" name="subscription_plan" value="Monthly Treat Box" required> Monthly Treat Box (৳400/month)</label>
            <label><input type="radio" name="subscription_plan" value="Surprise Box" required> Surprise Box (৳450/box)</label>
            <button type="submit" class="modal-subscribe">Confirm Subscription</button>
        </form>
    </div>
</div>

<script>
// Modal functionality
var modal = document.getElementById("subscriptionModal");
var btn = document.getElementById("openModalBtn");
var closeBtn = document.getElementById("closeModalBtn");

if (btn && !btn.disabled) { // Only attach click event if the button is not disabled
    btn.onclick = () => { modal.style.display = "block"; modal.setAttribute('aria-hidden','false'); };
}
if (closeBtn) closeBtn.onclick = () => { modal.style.display = "none"; modal.setAttribute('aria-hidden','true'); };
window.onclick = e => { if (e.target == modal) { modal.style.display = "none"; modal.setAttribute('aria-hidden','true'); } };

// Hide the modal after a successful subscription message is displayed
<?php if (isset($_GET['status']) && str_starts_with($_GET['status'], 'You have successfully subscribed')): ?>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById("subscriptionModal");
        if (modal) {
            modal.style.display = "none";
            modal.setAttribute('aria-hidden','true');
        }
    });
<?php endif; ?>
</script>

</body>
</html> 