<?php
// config/db.php - Database Configuration

// 1. Database Credentials (CRITICAL: FIX THESE)
$host = 'localhost:3307'; 
$db   = 'bakery_db'; // Ensure this matches the name you created in phpMyAdmin

// -------------------------------------------------------------------
// USE YOUR CONFIRMED CREDENTIALS:
// -------------------------------------------------------------------

$user = 'admin_master';   // <-- Using your confirmed username
$pass = 'newpass123';     // <-- Using your confirmed password

// -------------------------------------------------------------------

// 2. Establish Connection using MySQLi
$conn = new mysqli($host, $user, $pass, $db); // This line caused the error

// 3. Check Connection (rest of the code is fine)
if ($conn->connect_error) {
    // If the error persists, it means the MySQL user setup (outside of this file) is incorrect.
    die("Connection failed: " . $conn->connect_error);
}

// 4. Set Charset
$conn->set_charset("utf8");
?>