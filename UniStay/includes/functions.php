<?php
// Utility functions for the application

// JWT Token handling
function generateToken($userId, $email) {
    $payload = [
        'user_id' => $userId,
        'email' => $email,
        'iat' => time(),
        'exp' => time() + (24 * 60 * 60) // 24 hours
    ];
    
    return base64_encode(json_encode($payload));
}

function verifyToken($token) {
    try {
        $decoded = json_decode(base64_decode($token), true);
        
        if (!$decoded || empty($decoded['exp']) || $decoded['exp'] < time()) {
            return null;
        }
        
        return $decoded;
    } catch (Exception $e) {
        return null;
    }
}

// Get current user
function getCurrentUser() {
    if (!empty($_SESSION['user'])) {
        return $_SESSION['user'];
    }
    
    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
        $token = str_replace('Bearer ', '', $_SERVER['HTTP_AUTHORIZATION']);
        $user = verifyToken($token);
        if ($user) {
            $_SESSION['user'] = $user;
            return $user;
        }
    }
    
    return null;
}

// Check if user is authenticated
function isAuthenticated() {
    return getCurrentUser() !== null;
}

// Require authentication
function requireAuth() {
    if (!isAuthenticated()) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

// Require admin role
function requireAdmin() {
    requireAuth();
    $user = getCurrentUser();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Response JSON
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}

// Sanitize input
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Get URL parameter
function getParam($name, $default = null) {
    return $_GET[$name] ?? $default;
}

// Get POST parameter
function postParam($name, $default = null) {
    return $_POST[$name] ?? $default;
}

// Get request body as JSON
function getJsonBody() {
    $body = file_get_contents('php://input');
    return json_decode($body, true);
}

// Generate UUID
function generateId() {
    return bin2hex(random_bytes(8));
}

// Format price
function formatPrice($price) {
    return 'R ' . number_format($price, 2);
}

// Format date
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

// Get distance between coordinates
function getDistance($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371; // km
    
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    
    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon / 2) * sin($dLon / 2);
    
    $c = 2 * asin(sqrt($a));
    return round($earth_radius * $c, 1);
}

// Redirect
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// Flash message
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash() {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// Log action
function logAction($action, $details = []) {
    $logFile = LOGS_DIR . date('Y-m-d') . '.log';
    $user = getCurrentUser();
    $userId = $user['user_id'] ?? 'guest';
    
    $logEntry = json_encode([
        'timestamp' => date('Y-m-d H:i:s'),
        'user_id' => $userId,
        'action' => $action,
        'details' => $details,
        'ip' => $_SERVER['REMOTE_ADDR']
    ]) . "\n";
    
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

// Pagination
function getPaginationData($page, $perPage, $total) {
    $page = max(1, intval($page));
    $offset = ($page - 1) * $perPage;
    $totalPages = ceil($total / $perPage);
    
    return [
        'page' => $page,
        'perPage' => $perPage,
        'offset' => $offset,
        'total' => $total,
        'totalPages' => $totalPages,
        'hasNextPage' => $page < $totalPages,
        'hasPrevPage' => $page > 1
    ];
}
