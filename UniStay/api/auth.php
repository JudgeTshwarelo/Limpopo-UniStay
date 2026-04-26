<?php
// Authentication API

$db = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];

// Register
if ($method === 'POST' && $_SERVER['REQUEST_URI'] === '/UniStay/api/auth/register') {
    $data = getJsonBody() ?? $_POST;
    
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $name = $data['name'] ?? '';
    $role = $data['role'] ?? 'student';
    $university = $data['university'] ?? '';
    
    if (!$email || !$password || !$name) {
        jsonResponse(['error' => 'Missing required fields'], 400);
    }
    
    if (!validateEmail($email)) {
        jsonResponse(['error' => 'Invalid email'], 400);
    }
    
    // Check if user exists
    $existing = $db->fetchOne("SELECT id FROM users WHERE email = '" . $db->escape($email) . "'");
    if ($existing) {
        jsonResponse(['error' => 'Email already registered'], 400);
    }
    
    $id = generateId();
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    
    try {
        $db->execute("INSERT INTO users (id, email, password_hash, name, role, university) 
            VALUES ('$id', '" . $db->escape($email) . "', '" . $db->escape($passwordHash) . "', '" . $db->escape($name) . "', '" . $db->escape($role) . "', '" . $db->escape($university) . "')");
        
        logAction('user_registered', ['email' => $email, 'role' => $role]);
        
        $token = generateToken($id, $email);
        jsonResponse([
            'message' => 'Registration successful',
            'token' => $token,
            'user' => ['id' => $id, 'email' => $email, 'name' => $name, 'role' => $role]
        ], 201);
    } catch (Exception $e) {
        jsonResponse(['error' => $e->getMessage()], 500);
    }
}

// Login
if ($method === 'POST' && $_SERVER['REQUEST_URI'] === '/UniStay/api/auth/login') {
    $data = getJsonBody() ?? $_POST;
    
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    if (!$email || !$password) {
        jsonResponse(['error' => 'Email and password required'], 400);
    }
    
    $user = $db->fetchOne("SELECT * FROM users WHERE email = '" . $db->escape($email) . "'");
    
    if (!$user || !password_verify($password, $user['password_hash'])) {
        jsonResponse(['error' => 'Invalid credentials'], 401);
    }
    
    $token = generateToken($user['id'], $user['email']);
    
    // Set session
    $_SESSION['user'] = [
        'user_id' => $user['id'],
        'email' => $user['email'],
        'name' => $user['name'],
        'role' => $user['role']
    ];
    
    logAction('user_login', ['email' => $email]);
    
    jsonResponse([
        'message' => 'Login successful',
        'token' => $token,
        'user' => [
            'id' => $user['id'],
            'email' => $user['email'],
            'name' => $user['name'],
            'role' => $user['role'],
            'university' => $user['university']
        ]
    ]);
}

// Logout
if ($method === 'POST' && $_SERVER['REQUEST_URI'] === '/UniStay/api/auth/logout') {
    session_destroy();
    jsonResponse(['message' => 'Logged out successfully']);
}

// Get current user
if ($method === 'GET' && $_SERVER['REQUEST_URI'] === '/UniStay/api/auth/me') {
    $user = getCurrentUser();
    
    if (!$user) {
        jsonResponse(['error' => 'Not authenticated'], 401);
    }
    
    jsonResponse(['user' => $user]);
}

jsonResponse(['error' => 'Method not allowed'], 405);
