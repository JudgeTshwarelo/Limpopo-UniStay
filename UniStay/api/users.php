<?php
// Users API

$db = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];

// Get user profile
if ($method === 'GET') {
    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $requestUri = str_replace('/UniStay/api/users', '', $requestUri);
    
    if (empty($requestUri) || $requestUri === '/') {
        requireAuth();
        $user = getCurrentUser();
        
        $profile = $db->fetchOne("SELECT id, email, name, role, university, phone, bio, avatar_url, email_verified, created_at FROM users WHERE id = '" . $db->escape($user['user_id']) . "'");
        jsonResponse(['user' => $profile]);
    } else {
        // Get specific user (public info only)
        $userId = trim($requestUri, '/');
        $user = $db->fetchOne("SELECT id, email, name, avatar_url FROM users WHERE id = '" . $db->escape($userId) . "'");
        if ($user) {
            jsonResponse(['user' => $user]);
        } else {
            jsonResponse(['error' => 'User not found'], 404);
        }
    }
}

// Update user profile
if ($method === 'PUT') {
    requireAuth();
    $currentUser = getCurrentUser();
    
    $data = getJsonBody() ?? $_POST;
    
    $updates = [];
    if (isset($data['name'])) $updates[] = "name = '" . $db->escape($data['name']) . "'";
    if (isset($data['phone'])) $updates[] = "phone = '" . $db->escape($data['phone']) . "'";
    if (isset($data['bio'])) $updates[] = "bio = '" . $db->escape($data['bio']) . "'";
    if (isset($data['university'])) $updates[] = "university = '" . $db->escape($data['university']) . "'";
    
    if (!empty($updates)) {
        $db->execute("UPDATE users SET " . implode(', ', $updates) . " WHERE id = '" . $db->escape($currentUser['user_id']) . "'");
        logAction('profile_updated', ['user_id' => $currentUser['user_id']]);
        jsonResponse(['message' => 'Profile updated successfully']);
    } else {
        jsonResponse(['error' => 'No fields to update'], 400);
    }
}

// Change password
if ($method === 'POST' && strpos($_SERVER['REQUEST_URI'], '/api/users/change-password') !== false) {
    requireAuth();
    $user = getCurrentUser();
    
    $data = getJsonBody() ?? $_POST;
    $oldPassword = $data['old_password'] ?? '';
    $newPassword = $data['new_password'] ?? '';
    
    if (!$oldPassword || !$newPassword) {
        jsonResponse(['error' => 'Both passwords required'], 400);
    }
    
    // Verify old password
    $userRecord = $db->fetchOne("SELECT password_hash FROM users WHERE id = '" . $db->escape($user['user_id']) . "'");
    
    if (!password_verify($oldPassword, $userRecord['password_hash'])) {
        jsonResponse(['error' => 'Invalid current password'], 401);
    }
    
    $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
    $db->execute("UPDATE users SET password_hash = '" . $db->escape($newHash) . "' WHERE id = '" . $db->escape($user['user_id']) . "'");
    
    logAction('password_changed', ['user_id' => $user['user_id']]);
    jsonResponse(['message' => 'Password changed successfully']);
}

jsonResponse(['error' => 'Method not allowed'], 405);
