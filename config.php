<?php
// Database configuration with error handling and charset
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'auth_project';

// First connect without database to create it if needed
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if (!$conn->query($sql)) {
    die(json_encode(['error' => 'Failed to create database: ' . $conn->error]));
}

// Select the database
if (!$conn->select_db($database)) {
    die(json_encode(['error' => 'Failed to select database: ' . $conn->error]));
}

// Create users table if it doesn't exist
$usersTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($usersTable)) {
    die(json_encode(['error' => 'Failed to create users table: ' . $conn->error]));
}

// Create user_logs table if it doesn't exist
$logsTable = "CREATE TABLE IF NOT EXISTS user_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255),
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if (!$conn->query($logsTable)) {
    die(json_encode(['error' => 'Failed to create logs table: ' . $conn->error]));
}

// Set charset to UTF-8 for proper encoding
$conn->set_charset("utf8mb4");

// Set timezone
date_default_timezone_set('America/New_York');

// Function to get connection (for includes)
function getConnection() {
    global $conn;
    return $conn;
}
?>