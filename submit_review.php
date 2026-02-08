<?php
// submit_review.php

// 1. Include the separate database connection file
require_once 'db.php'; 

// NOTE: The $conn variable is now available for use from db.php

// 2. Process Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and get input data
    $product_name = trim($_POST['product_name']);
    $rating = (int)$_POST['rating'];
    $review_text = trim($_POST['review_text']);
    $reviewer_name = trim($_POST['reviewer_name']);
    
    // Set reviewer_name to NULL if empty
    $reviewer_name = empty($reviewer_name) ? NULL : $reviewer_name;

    // Validate rating
    if ($rating < 1 || $rating > 5) {
        header("Location: menu.php?review_status=error&message=" . urlencode("Invalid rating provided."));
        // Use $conn->close() here since the connection was opened in db.php
        $conn->close(); 
        exit();
    }

    // 3. Prepare and Bind (Assuming you added 'product_name' to your reviews table)
    // Table columns: review_id, product_name, user_name, rating, comment, created_at
    $stmt = $conn->prepare("INSERT INTO reviews (product_name, user_name, rating, comment) VALUES (?, ?, ?, ?)");
    
    // 'ssis' stands for string (product_name), string (user_name), integer (rating), string (comment)
    $stmt->bind_param("ssis", $product_name, $reviewer_name, $rating, $review_text);
    
    // 4. Execute and Redirect
    if ($stmt->execute()) {
        // Success: Redirect back to menu.php with a success message
        header("Location: menu.php?review_status=success&item=" . urlencode($product_name));
    } else {
        // Error
        header("Location: menu.php?review_status=error&message=" . urlencode("Error saving review: " . $stmt->error));
    }
    
    $stmt->close();
    $conn->close();
    exit();
}

// If someone tries to access this file directly
header("Location: menu.php");
exit();
?>