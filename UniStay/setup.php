<?php
// Database initialization - Run once to set up tables

// This file should be run once during setup
// Access via: http://localhost:8000/setup.php

if (php_sapi_name() !== 'cli' && !isset($_GET['init'])) {
    die('This file should only be run from CLI or with ?init query parameter');
}

require_once __DIR__ . '/config.php';

$connection = new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);

if ($connection->connect_error) {
    die('Connection failed: ' . $connection->connect_error);
}

// Create database
$dbName = DB_NAME;
$sql = "CREATE DATABASE IF NOT EXISTS $dbName";
if ($connection->query($sql) !== true) {
    die('Error creating database: ' . $connection->error);
}

$connection->select_db($dbName);

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(16) PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    role ENUM('student', 'landlord', 'admin') DEFAULT 'student',
    university VARCHAR(100),
    phone VARCHAR(20),
    bio TEXT,
    avatar_url VARCHAR(500),
    email_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
)";
$connection->query($sql);

// Create listings table
$sql = "CREATE TABLE IF NOT EXISTS listings (
    id VARCHAR(16) PRIMARY KEY,
    landlord_email VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description LONGTEXT,
    price_per_month DECIMAL(10,2) NOT NULL,
    room_type ENUM('single_room', 'shared_room', 'apartment', 'bachelor_flat', 'cottage') NOT NULL,
    university VARCHAR(100) NOT NULL,
    distance_from_campus DECIMAL(5,2),
    address VARCHAR(255) NOT NULL,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    image_url VARCHAR(500),
    amenities JSON,
    rooms_available INT DEFAULT 1,
    verification_status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    availability_status ENUM('available', 'occupied') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_landlord (landlord_email),
    INDEX idx_university (university),
    INDEX idx_verification (verification_status),
    FULLTEXT INDEX ft_search (title, description, address)
)";
$connection->query($sql);

// Create reviews table
$sql = "CREATE TABLE IF NOT EXISTS reviews (
    id VARCHAR(16) PRIMARY KEY,
    listing_id VARCHAR(16) NOT NULL,
    reviewer_email VARCHAR(255) NOT NULL,
    reviewer_name VARCHAR(255) NOT NULL,
    rating INT NOT NULL CHECK(rating >= 1 AND rating <= 5),
    comment TEXT,
    landlord_email VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    INDEX idx_listing (listing_id),
    INDEX idx_reviewer (reviewer_email)
)";
$connection->query($sql);

// Create favorites table
$sql = "CREATE TABLE IF NOT EXISTS favorites (
    id VARCHAR(16) PRIMARY KEY,
    listing_id VARCHAR(16) NOT NULL,
    user_email VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorite (listing_id, user_email),
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    INDEX idx_user (user_email)
)";
$connection->query($sql);

// Create inquiries table
$sql = "CREATE TABLE IF NOT EXISTS inquiries (
    id VARCHAR(16) PRIMARY KEY,
    listing_id VARCHAR(16) NOT NULL,
    listing_title VARCHAR(255),
    student_email VARCHAR(255) NOT NULL,
    student_name VARCHAR(255),
    landlord_email VARCHAR(255),
    message TEXT,
    inquiry_type ENUM('general', 'viewing_request', 'booking_request') DEFAULT 'general',
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    INDEX idx_student (student_email),
    INDEX idx_landlord (landlord_email),
    INDEX idx_listing (listing_id)
)";
$connection->query($sql);

// Create messages table
$sql = "CREATE TABLE IF NOT EXISTS messages (
    id VARCHAR(16) PRIMARY KEY,
    sender_email VARCHAR(255) NOT NULL,
    receiver_email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    content TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_receiver (receiver_email),
    INDEX idx_sender (sender_email),
    INDEX idx_conversation (sender_email, receiver_email)
)";
$connection->query($sql);

// Create reports table
$sql = "CREATE TABLE IF NOT EXISTS reports (
    id VARCHAR(16) PRIMARY KEY,
    listing_id VARCHAR(16),
    reporter_email VARCHAR(255) NOT NULL,
    reason VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE SET NULL,
    INDEX idx_status (status)
)";
$connection->query($sql);

echo "Database setup completed successfully!\n";
$connection->close();
