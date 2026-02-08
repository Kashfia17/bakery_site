<?php
// menu.php

// NOTE: You MUST create a 'db_connect.php' file that establishes your $conn connection.
include 'db.php';
// --- PHP BLOCK TO DISPLAY REVIEW STATUS ---
if (isset($_GET['review_status'])) {
    $status = $_GET['review_status'];
    $message = '';
    
    if ($status === 'success') {
        $item = htmlspecialchars($_GET['item']);
        $message = "✅ Thank you for reviewing **" . $item . "**! Your feedback is valuable.";
        echo "<div style='background: #e6ffe6; color: #006600; padding: 10px; text-align: center; font-weight: bold; position: sticky; top: 0; z-index: 1001;'>$message</div>";
    } elseif ($status === 'error') {
        $error_message = htmlspecialchars($_GET['message']);
        $message = "❌ Review Submission Failed: " . $error_message;
        echo "<div style='background: #ffcccc; color: #cc0000; padding: 10px; text-align: center; font-weight: bold; position: sticky; top: 0; z-index: 1001;'>$message</div>";
    }
}


// --- DATABASE FETCHING LOGIC ---
$categories_map = [
    'cakes' => 'Cakes', 
    'donuts' => 'Donuts', 
    'desserts' => 'Desserts'
    // Add any other categories you have in your database
];
$menu_items = [];

// fetch from 'items' table has columns: id, name, price, category, image_path
$sql = "SELECT id, category,name,price , image_path FROM items ORDER BY category, name";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Group items by their category name (which should match the keys in $categories_map)
            $menu_items[strtolower($row['category'])][] = $row;
        }
    }
    // Free result set
    $result->free(); 
} else {
    // jodi error ashe error show korbe
    error_log("Database Error: " . $conn->error);
}

// Close connection after fetching data
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Menu | Oven Tales</title>

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* ---------- BASE STYLE ---------- */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}
body {
    background: #fff7e9;
    color: #4a2b0f;
}

/* ---------- NAVBAR ---------- */
header {
    background: #7b4b13;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}
.logo {
    font-family: "Pacifico", cursive;
    font-size: 30px;
}
nav a {
    color: #fff;
    text-decoration: none;
    margin: 0 15px;
    font-weight: 500;
}
nav a:hover {
    text-decoration: underline;
}
.search-box {
    display: flex;
    align-items: center;
    background-color: white;
    border-radius: 6px;
    padding: 4px 10px;
    width: 250px;
}
.search-box input {
    border: none;
    outline: none;
    padding: 6px 10px;
    width: 160px;
}
.search-box button {
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 6px 8px;
    font-size: 18px;
}

/* ---------- MENU CONTENT ---------- */
.menu-container {
    padding: 40px 80px;
}
.category-title {
    font-size: 30px;
    font-weight: 600;
    margin: 30px 0 20px;
    border-left: 6px solid #7b4b13;
    padding-left: 12px;
}
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
}
.product-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    text-align: center;
    padding: 15px;
    transition: transform 0.3s ease, background 0.5s ease;
}
.product-card:hover {
    transform: translateY(-5px);
}
.product-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 10px;
}
.product-name {
    font-size: 18px;
    margin-bottom: 5px;
    text-transform: capitalize;
}
.product-price {
    font-weight: bold;
    color: #7b4b13;
}
.add-button {
    background: #7b4b13;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 8px;
    margin-right: 5px; 
    transition: background 0.3s;
}
.review-button {
    background: #a36a33; 
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 8px;
    transition: background 0.3s;
}
.add-button:hover {
    background: #5d3d1b;
}
.review-button:hover {
    background: #7b4b13;
}


/* ---------- MODAL STYLES ---------- */
.cart-btn {
    position: fixed;
    right: 40px;
    bottom: 40px;
    background: #7b4b13;
    color: #fff;
    font-size: 18px;
    padding: 15px 25px;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    transition: background 0.3s;
}
.cart-btn:hover {
    background: #a36a33;
}
.cart-modal {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #fffaf3;
    border-radius: 12px;
    width: 400px;
    max-width: 90%;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    padding: 20px;
    z-index: 1000;
}
.cart-modal h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #7b4b13;
}
.cart-items {
    max-height: 250px;
    overflow-y: auto;
}
.cart-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 5px;
}
.cart-total {
    text-align: right;
    margin-top: 10px;
    font-weight: bold;
    color: #4a2b0f;
}
.cart-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}
.cart-actions button {
    flex: 1;
    margin: 0 5px;
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}
#closeCart, #closeReview {
    background: #ccc;
    color: #333;
}
#finalizeOrder, #submitReview {
    background: #7b4b13;
    color: #fff;
}
#finalizeOrder:hover, #submitReview:hover {
    background: #a36a33;
}

/* Responsive */
@media (max-width: 950px) {
    .menu-container { padding: 20px; }
    .category-title { font-size: 24px; }
    .cart-btn { right: 20px; bottom: 20px; }
    header { padding: 10px 20px; flex-direction: column; }
    nav { margin-top: 10px; }
}
</style>
</head>

<body>

<header>
    <div class="logo">Oven Tales</div>
    <div class="search-box">
        <input type="text" placeholder="Search..." id="searchInput" />
        <button onclick="searchDesserts()">🔍</button>
    </div>
    <nav>
        <a href="home.php">Home</a>
        <a href="menu.php"class="active">Menu</a>
        <a href="contact.php">Contact</a>
        <a href="about.php?guest=true">About</a>
    </nav>
</header>

<main class="menu-container">

    <?php 
    // --- database theke menu item fetch kore ---
    foreach ($categories_map as $category_key => $category_title) {
        if (!empty($menu_items[$category_key])) {
            // Output Category Title
            echo '<h2 class="category-title" data-item-name="' . htmlspecialchars($category_key) . '">' . htmlspecialchars($category_title) . '</h2>';
            echo '<div class="product-grid">';

            // prottek catagoy te loop cholbe
            foreach ($menu_items[$category_key] as $item) {
        
                $name = htmlspecialchars($item['name']);
                $lower_name = strtolower($name);
                $price = (int)$item['price']; 
                $image_path = htmlspecialchars($item['image_path']);
                
                // Escape name for use in JavaScript functions
                $js_name = addslashes($name);

                echo '

                <div class="product-card" data-item-name="' . $lower_name . '" data-price="' . $price . '">
                    <img src="' . $image_path . '" alt="' . $name . '">
                    <p class="product-name">' . $name . '</p>
                    <p class="product-price">' . $price . 'tk</p>
                    <button class="add-button" onclick="addToCart(\'' . $js_name . '\',' . $price . ')">Add</button>
                    <button class="review-button" onclick="openReviewModal(\'' . $js_name . '\')">⭐ Review</button>
                </div>
                ';
            }

            echo '</div>'; // close product-grid
        }
    }
     // jodi database a kono naam na thake
    if (empty($menu_items)) {
         echo '<p style="text-align: center; margin-top: 50px;">No items are currently available in the menu.</p>';
    }
    // --- END DYNAMIC GENERATION ---
    ?>

</main>
<!-- Cart Button -->
<button class="cart-btn" onclick="openCart()">🛒 View Cart</button>
<!-- ========== CART MODAL ========== -->
<div id="cartModal" class="cart-modal">
    <h2>Your Cart</h2>
    <div id="cartItems" class="cart-items"></div>
    <div id="cartTotal" class="cart-total">Total: 0tk</div>
    <div class="cart-actions">
        <button id="closeCart" onclick="closeCart()">Close</button>
        <button id="finalizeOrder" onclick="finalizeOrder()">Finalize Order</button>
    </div>
</div>
<!-- ========== REVIEW MODAL ========== -->
<div id="reviewModal" class="cart-modal">
    <h2 id="reviewModalTitle">Review Product</h2>
    <form id="reviewForm" method="POST" action="submit_review.php">
        <input type="hidden" name="product_name" id="reviewProductName">
        
        <p style="margin-bottom: 5px;">Your Name (Optional):</p>
        <input type="text" name="reviewer_name" id="reviewerName" style="width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
      
        <p style="margin-bottom: 5px;">Rating (Click to select):</p>
        <div id="ratingStars" style="font-size: 28px; cursor: pointer; margin-bottom: 15px; text-align: center;">
            <span class="star" data-value="1">★</span>
            <span class="star" data-value="2">★</span>
            <span class="star" data-value="3">★</span>
            <span class="star" data-value="4">★</span>
            <span class="star" data-value="5">★</span>
        </div>
        <input type="hidden" name="rating" id="reviewRating" value="5">

        <p style="margin-bottom: 5px;">Your Review (Required):</p>
        <textarea name="review_text" id="reviewText" rows="4" required placeholder="Tell us what you loved or how we can improve!" style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;"></textarea>

        <div class="cart-actions">
            <button type="button" onclick="closeReviewModal()" id="closeReview">Cancel</button>
            <button type="submit" id="submitReview">Submit Review</button>
        </div>
    </form>
</div>

<script>
// --- GLOBAL JS ---
let cart = [];
let selectedRating = 5; 

// --- SEARCH & INITIALIZATION LOGIC ---
window.addEventListener("DOMContentLoaded", () => {
    const params = new URLSearchParams(window.location.search);
    const searchItem = params.get("search");

    // Initialize Star Rating Event Listeners
    const stars = document.querySelectorAll('#ratingStars .star');
    stars.forEach(star => {
        star.addEventListener('click', handleStarClick);
    });
    updateStarDisplay(5);
    
    // --- SEARCH SCROLL LOGIC ---
    if (searchItem) {
        const searchKey = searchItem.toLowerCase().trim(); 
        let firstMatch = null;
        
        // 1. ITERATE & CHECK FOR PARTIAL MATCH IN ALL PRODUCTS
        const productCards = document.querySelectorAll('.product-card');
        
        productCards.forEach(card => {
            const productName = card.getAttribute('data-item-name').toLowerCase();
            
            // Check if the product name CONTAINS the search key
            if (productName.includes(searchKey)) {
                // Keep the first match found, as this is the one we will scroll to
                if (!firstMatch) {
                    firstMatch = card;
                }
            } 
        });

        // 2. SCROLL AND GIVE FEEDBACK
        if (firstMatch) {
            // Found a product item (e.g., searching "cake" finds "chocolate cake")
            firstMatch.scrollIntoView({ behavior: "smooth", block: "center" }); 
            
            // Highlight logic only for the first matched product card
            firstMatch.style.background = "#fff2cc"; // Light yellow highlight
            setTimeout(() => {
                firstMatch.style.background = "white"; 
            }, 5000); 
            
        } else {
            // 3. FALLBACK: Check for exact match on Category Title (if no partial match was found in products)
            const categoryElement = document.querySelector(`.category-title[data-item-name="${searchKey}"]`);
            
            if (categoryElement) {
                categoryElement.scrollIntoView({ behavior: "smooth", block: "center" });
            } else {
                // NOT Found: Alert the user
                alert(`Items matching "${searchItem}" not found in menu!`);
            }
        }
    }
});

// --- SEARCH TRIGGER FUNCTION (Remains the same) ---
function searchDesserts(){
    const input = document.getElementById("searchInput").value;
    if(input.trim()===""){
        alert("Please enter something to search!");
    } else {
        window.location.href = "menu.php?search=" + encodeURIComponent(input);
    }
}

// --- CART LOGIC (Remains the same) ---

function updateCartIconCount() {
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    const cartBtn = document.querySelector('.cart-btn');
    cartBtn.innerHTML = `🛒 View Cart (${totalQty})`;
}

function addToCart(name, price) {
    // Convert price to number just in case it's passed as a string
    price = parseInt(price); 
    const item = cart.find(i => i.name === name);
    if (item) item.qty++;
    else cart.push({ name, price, qty: 1 });
    updateCartIconCount(); 
    alert(name + " added to cart!");
}

function openCart() {
    const modal = document.getElementById("cartModal");
    const itemsContainer = document.getElementById("cartItems");
    const totalDisplay = document.getElementById("cartTotal");

    itemsContainer.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        itemsContainer.innerHTML = "<p style='text-align: center; color: #7b4b13;'>Your cart is empty.</p>";
    } else {
        cart.forEach(item => {
            total += item.price * item.qty;
            const div = document.createElement("div");
            div.classList.add("cart-item");
            div.innerHTML = `<span>${item.name} (x${item.qty})</span><span>${item.price * item.qty}tk</span>`;
            itemsContainer.appendChild(div);
        });
    }

    totalDisplay.innerText = "Total: " + total + "tk";
    modal.style.display = "block";
}

function closeCart() {
    document.getElementById("cartModal").style.display = "none";
}

function finalizeOrder() {
    if(cart.length === 0){
        alert("Your cart is empty!");
        return;
    }
    alert("Thank you for your order! 🍰\nTotal: " + document.getElementById("cartTotal").innerText);
    cart = [];
    updateCartIconCount(); 
    closeCart();
}

updateCartIconCount();


// --- REVIEW FUNCTIONS (Remains the same) ---

function openReviewModal(productName) {
    const modal = document.getElementById("reviewModal");
    
    document.getElementById("reviewProductName").value = productName;
    document.getElementById("reviewModalTitle").innerText = `Review ${productName}`;
    
    document.getElementById("reviewForm").reset();
    selectedRating = 5;
    document.getElementById("reviewRating").value = 5;
    updateStarDisplay(5);
    
    modal.style.display = "block";
}

function closeReviewModal() {
    document.getElementById("reviewModal").style.display = "none";
}

function handleStarClick(event) {
    const starValue = parseInt(event.target.getAttribute('data-value'));
    selectedRating = starValue;
    document.getElementById("reviewRating").value = starValue;
    updateStarDisplay(starValue);
}

function updateStarDisplay(rating) {
    const stars = document.querySelectorAll('#ratingStars .star');
    stars.forEach(star => {
        const starValue = parseInt(star.getAttribute('data-value'));
        if (starValue <= rating) {
            star.style.color = 'gold'; 
        } else {
            star.style.color = '#ccc';
        }
    });
}
</script>

</body>
</html