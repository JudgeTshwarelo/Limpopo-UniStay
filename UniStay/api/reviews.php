<?php
// Reviews API

$db = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    requireAuth();
    $user = getCurrentUser();
    
    if ($user['role'] !== 'student') {
        jsonResponse(['error' => 'Only students can leave reviews'], 403);
    }
    
    $data = getJsonBody() ?? $_POST;
    $listingId = $data['listing_id'] ?? '';
    $rating = intval($data['rating'] ?? 0);
    $comment = $data['comment'] ?? '';
    
    if (!$listingId || !$rating || !$comment || $rating < 1 || $rating > 5) {
        jsonResponse(['error' => 'Invalid review data'], 400);
    }
    
    // Get listing
    $listing = $db->fetchOne("SELECT * FROM listings WHERE id = '" . $db->escape($listingId) . "'");
    if (!$listing) {
        jsonResponse(['error' => 'Listing not found'], 404);
    }
    
    // Check if already reviewed
    $existing = $db->fetchOne("SELECT id FROM reviews WHERE listing_id = '" . $db->escape($listingId) . "' AND reviewer_email = '" . $db->escape($user['email']) . "'");
    
    if ($existing) {
        jsonResponse(['error' => 'You already reviewed this listing'], 400);
    }
    
    $id = generateId();
    $db->execute("INSERT INTO reviews (id, listing_id, reviewer_email, reviewer_name, rating, comment, landlord_email) 
        VALUES ('$id', '" . $db->escape($listingId) . "', '" . $db->escape($user['email']) . "', '" . $db->escape($user['name']) . "', $rating, '" . $db->escape($comment) . "', '" . $db->escape($listing['landlord_email']) . "')");
    
    logAction('review_created', ['listing_id' => $listingId, 'rating' => $rating]);
    jsonResponse(['id' => $id, 'message' => 'Review posted successfully'], 201);
}

if ($method === 'GET') {
    $listingId = getParam('listing_id', '');
    
    if ($listingId) {
        $reviews = $db->fetchAll("SELECT * FROM reviews WHERE listing_id = '" . $db->escape($listingId) . "' ORDER BY created_at DESC");
        jsonResponse(['data' => $reviews]);
    } else {
        jsonResponse(['error' => 'listing_id required'], 400);
    }
}

jsonResponse(['error' => 'Method not allowed'], 405);
