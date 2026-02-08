<?php
// db.php

// --- Database Configuration ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bakerydb"; // Ensure this matches your database name

// --- Database Connection ---
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Stop execution and display a descriptive error if connection fails
    die("Database connection failed: " . $conn->connect_error);
}

// Set character set to UTF-8
$conn->set_charset("utf8");
?>