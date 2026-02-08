<?php
session_start();
include("db.php"); // Make sure db.php connects using $conn

// Basic check if the connection was successful (from db.php)
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    /* Global Styles */
    body {
        font-family: "Poppins", sans-serif;
        background-color: #fffaf5;
        margin: 0;
        padding: 0;
    }

    .admin-container {
        max-width: 1100px; /* Increased width for table content */
        margin: 50px auto;
        background-color: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 30px;
    }

    h2 {
        text-align: center;
        color: #5b3a29;
        font-size: 28px;
        margin-bottom: 30px;
    }

    /* Item Management Categories */
    .category {
        background-color: #f8e9d9;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }

    .category h3 {
        color: #6b3e26;
        font-size: 22px;
        margin-bottom: 10px;
    }

    .category ol {
        color: #333;
        font-size: 16px;
        line-height: 1.8;
    }

    button {
        background-color: #7b4b13;
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    button:hover {
        background-color: #a46a3a;
    }

    /* New Review Styles */
    .reviews-section {
        margin-top: 40px;
        background-color: #f3f9ff; /* Light blue background for contrast */
    }

    .reviews-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .reviews-table th, .reviews-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    .reviews-table th {
        background-color: #7b4b13;
        color: white;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 14px;
    }

    .reviews-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .reviews-table td.rating {
        text-align: center;
        font-weight: bold;
        color: gold;
        font-size: 18px;
    }
    
    .no-reviews {
        text-align: center;
        padding: 20px;
        color: #7b4b13;
    }

</style>
</head>
<body>
<div class="admin-container">
    <h2>Welcome, Admin 🍰</h2>

    <?php
    // Assuming you have an 'items' table with 'category', 'name', 'price'
    $categories = ["Cakes", "Donuts", "Desserts"];
    
    foreach ($categories as $category) {
        echo "<div class='category'>";
        echo "<h3>$category:</h3>";
        echo "<ol>";
        
        // Prepare the statement to prevent SQL injection, though $category is static
        if ($stmt = $conn->prepare("SELECT name, price FROM items WHERE category = ?")) {
            $stmt->bind_param("s", $category);
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($row = $result->fetch_assoc()) {
                echo "<li>{$row['name']} - {$row['price']}tk</li>";
            }
            $stmt->close();
        }

        echo "</ol>";
        echo "<button onclick=\"window.location='manage_items.php'\">Edit $category Items</button>";
        echo "</div>";
    }
    ?>
    
    <hr style="margin: 40px 0; border: 0; border-top: 1px solid #ccc;">

    <div class='category reviews-section'>
        <h3>Customer Reviews & Ratings ⭐️</h3>
        
        <?php
        // Fetch ALL reviews ordered by creation date (newest first)
        $review_query = "SELECT product_name, user_name, rating, comment, created_at FROM reviews ORDER BY created_at DESC";
        $reviews_result = $conn->query($review_query);
        
        if ($reviews_result && $reviews_result->num_rows > 0) {
            echo "<table class='reviews-table'>";
            echo "<thead><tr><th>Product</th><th>Rating</th><th>Reviewer</th><th>Comment</th><th>Date</th></tr></thead>";
            echo "<tbody>";
            
            while ($review = $reviews_result->fetch_assoc()) {
                // Formatting the date for readability
                $date_formatted = date("Y-m-d H:i", strtotime($review['created_at']));
                
                // Generating star icons based on the rating
                $stars = str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']);
                
                // Use "Anonymous" if user_name is NULL or empty
                $reviewer = empty($review['user_name']) ? 'Anonymous' : htmlspecialchars($review['user_name']);
                
                echo "<tr>";
                echo "<td>" . htmlspecialchars($review['product_name']) . "</td>";
                echo "<td class='rating' title='{$review['rating']} out of 5'>{$stars}</td>";
                echo "<td>{$reviewer}</td>";
                echo "<td>" . nl2br(htmlspecialchars($review['comment'])) . "</td>"; // nl2br handles line breaks
                echo "<td>{$date_formatted}</td>";
                echo "</tr>";
            }
            
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p class='no-reviews'>No customer reviews have been submitted yet.</p>";
        }
        
        // Close the connection if it hasn't been closed by db.php's implicit behavior
        // In this case, we'll assume the script is ending, but if it were larger, 
        // you'd explicitly close the connection here if it wasn't used elsewhere.
        //$conn->close();
        ?>
    </div>

</div>
</body>
</html>