<?php
// Database connection details
$dbhost = "127.0.0.1"; // Or use 'localhost'
$dbuser = "root";      // Default XAMPP user is 'root'
$dbpass = "";          // Default password for XAMPP is empty
$dbname = "bk";        // Your actual database name

// Establish a connection
try {
    $conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
    
    // Check the connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Function to escape strings (optional, but can be useful)
function escape_string($string) {
    global $conn;
    return $conn->real_escape_string($string);
}
?>