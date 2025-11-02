<?php
// Database configuration
$host = 'localhost';
$dbname = 'your_database_name';
$username = 'root'; // Replace with your actual database username
$password = ''; // Replace with your actual database password

try {
    // Log the connection attempt
    error_log("[" . date('Y-m-d H:i:s') . "] Attempting to connect to the database.\n", 3, __DIR__ . '/debug_log.txt');
    
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Log successful connection
    error_log("[" . date('Y-m-d H:i:s') . "] Database connection successful.\n", 3, __DIR__ . '/debug_log.txt');
} catch (PDOException $e) {
    // Log the error to a file
    error_log("[" . date('Y-m-d H:i:s') . "] Database connection failed: " . $e->getMessage() . "\n", 3, __DIR__ . '/error_log.txt');
    // Log the stack trace for debugging
    error_log("[" . date('Y-m-d H:i:s') . "] Stack trace: " . $e->getTraceAsString() . "\n", 3, __DIR__ . '/debug_log.txt');
    // Display a user-friendly error message
    die("An error occurred while connecting to the database. Please try again later.");
}
?>
