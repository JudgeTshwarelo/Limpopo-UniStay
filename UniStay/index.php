<?php
session_start();

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/ui-components.php';

// Database connection
try {
    $db = Database::getInstance();
} catch (Exception $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

// Get current user from session or Bearer token
$currentUser = null;
if (!empty($_SESSION['user'])) {
    $currentUser = $_SESSION['user'];
} elseif (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
    // Check bearer token
    $token = str_replace('Bearer ', '', $_SERVER['HTTP_AUTHORIZATION']);
    $currentUser = verifyToken($token);
}

// Router
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = str_replace('/UniStay', '', $requestUri); // Remove project folder
$requestMethod = $_SERVER['REQUEST_METHOD'];

// API Routes
if (strpos($requestUri, '/api/') === 0) {
    header('Content-Type: application/json');
    
    // Handle API routing
    if (strpos($requestUri, '/api/listings') === 0) {
        require_once __DIR__ . '/api/listings.php';
    } elseif (strpos($requestUri, '/api/favorites') === 0) {
        require_once __DIR__ . '/api/favorites.php';
    } elseif (strpos($requestUri, '/api/reviews') === 0) {
        require_once __DIR__ . '/api/reviews.php';
    } elseif (strpos($requestUri, '/api/inquiries') === 0) {
        require_once __DIR__ . '/api/inquiries.php';
    } elseif (strpos($requestUri, '/api/auth') === 0) {
        require_once __DIR__ . '/api/auth.php';
    } elseif (strpos($requestUri, '/api/users') === 0) {
        require_once __DIR__ . '/api/users.php';
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'API endpoint not found']);
    }
    exit;
}

// Page Routes
switch (true) {
    case $requestUri === '/' || $requestUri === '':
        require_once __DIR__ . '/pages/home.php';
        break;
    case $requestUri === '/browse':
        require_once __DIR__ . '/pages/browse-listings.php';
        break;
    case strpos($requestUri, '/listing/') === 0:
        require_once __DIR__ . '/pages/listing-details.php';
        break;
    case $requestUri === '/favorites':
        require_once __DIR__ . '/pages/favorites.php';
        break;
    case $requestUri === '/messages':
        require_once __DIR__ . '/pages/messages.php';
        break;
    case $requestUri === '/dashboard':
        require_once __DIR__ . '/pages/landlord-dashboard.php';
        break;
    case $requestUri === '/add-property':
        require_once __DIR__ . '/pages/add-property.php';
        break;
    case strpos($requestUri, '/edit-property/') === 0:
        require_once __DIR__ . '/pages/add-property.php';
        break;
    case $requestUri === '/admin':
        require_once __DIR__ . '/pages/admin-panel.php';
        break;
    case $requestUri === '/login':
        require_once __DIR__ . '/pages/login.php';
        break;
    case $requestUri === '/register':
        require_once __DIR__ . '/pages/register.php';
        break;
    case $requestUri === '/logout':
        session_destroy();
        redirect('/');
        break;
    default:
        http_response_code(404);
        require_once __DIR__ . '/pages/404.php';
        break;
}
