<?php
// Favorites API

$db = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    requireAuth();
    $user = getCurrentUser();
    
    $data = getJsonBody() ?? $_POST;
    $listingId = $data['listing_id'] ?? '';
    
    if (!$listingId) {
        jsonResponse(['error' => 'listing_id required'], 400);
    }
    
    // Check if already favorited
    $existing = $db->fetchOne("SELECT id FROM favorites WHERE listing_id = '" . $db->escape($listingId) . "' AND user_email = '" . $db->escape($user['email']) . "'");
    
    if ($existing) {
        // Remove favorite
        $db->execute("DELETE FROM favorites WHERE id = '" . $db->escape($existing['id']) . "'");
        jsonResponse(['message' => 'Removed from favorites']);
    } else {
        // Add favorite
        $id = generateId();
        $db->execute("INSERT INTO favorites (id, listing_id, user_email) VALUES ('$id', '" . $db->escape($listingId) . "', '" . $db->escape($user['email']) . "')");
        logAction('favorite_added', ['listing_id' => $listingId]);
        jsonResponse(['message' => 'Added to favorites'], 201);
    }
}

if ($method === 'GET') {
    requireAuth();
    $user = getCurrentUser();
    
    $favorites = $db->fetchAll("SELECT listing_id FROM favorites WHERE user_email = '" . $db->escape($user['email']) . "'");
    jsonResponse(['data' => $favorites]);
}

jsonResponse(['error' => 'Method not allowed'], 405);
