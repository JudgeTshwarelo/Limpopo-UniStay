<?php
// Configuration file for UniStay PHP application

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'unistay_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', 3306);

// App Configuration
define('APP_URL', 'http://localhost:8000');
define('APP_NAME', 'UniStay');
define('APP_VERSION', '1.0.0');

// Security
define('JWT_SECRET', 'your_jwt_secret_key_change_this');
define('SESSION_TIMEOUT', 3600);

// Universities
define('UNIVERSITIES', [
    'University of Limpopo',
    'University of Venda',
    'University of Johannesburg'
]);

// Room Types
define('ROOM_TYPES', [
    'single_room' => 'Single Room',
    'shared_room' => 'Shared Room',
    'apartment' => 'Apartment',
    'bachelor_flat' => 'Bachelor Flat',
    'cottage' => 'Cottage'
]);

// Verification Status
define('VERIFICATION_STATUSES', [
    'pending' => 'Pending',
    'verified' => 'Verified',
    'rejected' => 'Rejected'
]);

// Availability Status
define('AVAILABILITY_STATUSES', [
    'available' => 'Available',
    'occupied' => 'Occupied'
]);

// Inquiry Types
define('INQUIRY_TYPES', [
    'general' => 'General',
    'viewing_request' => 'Viewing Request',
    'booking_request' => 'Booking Request'
]);

// Setup file paths
define('UPLOADS_DIR', __DIR__ . '/uploads/');
define('TEMP_DIR', __DIR__ . '/temp/');
define('LOGS_DIR', __DIR__ . '/logs/');
