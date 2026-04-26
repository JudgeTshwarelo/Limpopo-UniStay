<?php
// Listings API

$db = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = str_replace('/UniStay/api/listings', '', $requestUri);

// Get all listings or specific listing
if ($method === 'GET') {
    if (empty($requestUri) || $requestUri === '/') {
        $page = max(1, intval(getParam('page', 1)));
        $perPage = intval(getParam('per_page', 12));
        $offset = ($page - 1) * $perPage;
        
        $listings = $db->fetchAll("SELECT * FROM listings WHERE availability_status = 'available' ORDER BY created_at DESC LIMIT $offset, $perPage");
        jsonResponse(['data' => $listings]);
    } else {
        // Get single listing
        $id = trim($requestUri, '/');
        $listing = $db->fetchOne("SELECT * FROM listings WHERE id = '" . $db->escape($id) . "'");
        if ($listing) {
            jsonResponse($listing);
        } else {
            jsonResponse(['error' => 'Listing not found'], 404);
        }
    }
}

// Create listing
if ($method === 'POST') {
    requireAuth();
    $user = getCurrentUser();
    
    if ($user['role'] !== 'landlord' && $user['role'] !== 'admin') {
        jsonResponse(['error' => 'Only landlords can create listings'], 403);
    }
    
    $data = getJsonBody();
    
    $id = generateId();
    $title = $data['title'] ?? '';
    $description = $data['description'] ?? '';
    $price = floatval($data['price_per_month'] ?? 0);
    $roomType = $data['room_type'] ?? '';
    $university = $data['university'] ?? '';
    $distance = floatval($data['distance_from_campus'] ?? 0);
    $address = $data['address'] ?? '';
    $lat = floatval($data['latitude'] ?? 0);
    $lon = floatval($data['longitude'] ?? 0);
    $rooms = intval($data['rooms_available'] ?? 1);
    
    if (!$title || !$price || !$roomType || !$address) {
        jsonResponse(['error' => 'Missing required fields'], 400);
    }
    
    try {
        $db->execute("INSERT INTO listings (id, landlord_email, title, description, price_per_month, room_type, university, distance_from_campus, address, latitude, longitude, rooms_available) 
            VALUES ('$id', '" . $db->escape($user['email']) . "', '" . $db->escape($title) . "', '" . $db->escape($description) . "', $price, '" . $db->escape($roomType) . "', '" . $db->escape($university) . "', $distance, '" . $db->escape($address) . "', $lat, $lon, $rooms)");
        
        logAction('listing_created', ['listing_id' => $id, 'title' => $title]);
        jsonResponse(['id' => $id, 'message' => 'Listing created successfully'], 201);
    } catch (Exception $e) {
        jsonResponse(['error' => $e->getMessage()], 500);
    }
}

// Update listing
if ($method === 'PUT') {
    requireAuth();
    $user = getCurrentUser();
    
    $id = trim(str_replace('/api/listings', '', $requestUri), '/');
    
    // Check ownership
    $listing = $db->fetchOne("SELECT * FROM listings WHERE id = '" . $db->escape($id) . "'");
    if (!$listing || ($listing['landlord_email'] !== $user['email'] && $user['role'] !== 'admin')) {
        jsonResponse(['error' => 'Unauthorized'], 403);
    }
    
    $data = getJsonBody();
    
    $updates = [];
    if (isset($data['title'])) $updates[] = "title = '" . $db->escape($data['title']) . "'";
    if (isset($data['description'])) $updates[] = "description = '" . $db->escape($data['description']) . "'";
    if (isset($data['price_per_month'])) $updates[] = "price_per_month = " . floatval($data['price_per_month']);
    if (isset($data['availability_status'])) $updates[] = "availability_status = '" . $db->escape($data['availability_status']) . "'";
    
    if (!empty($updates)) {
        $db->execute("UPDATE listings SET " . implode(', ', $updates) . " WHERE id = '" . $db->escape($id) . "'");
        logAction('listing_updated', ['listing_id' => $id]);
        jsonResponse(['message' => 'Listing updated successfully']);
    } else {
        jsonResponse(['error' => 'No fields to update'], 400);
    }
}

// Delete listing
if ($method === 'DELETE') {
    requireAuth();
    $user = getCurrentUser();
    
    $id = trim(str_replace('/api/listings', '', $requestUri), '/');
    
    // Check ownership
    $listing = $db->fetchOne("SELECT * FROM listings WHERE id = '" . $db->escape($id) . "'");
    if (!$listing || ($listing['landlord_email'] !== $user['email'] && $user['role'] !== 'admin')) {
        jsonResponse(['error' => 'Unauthorized'], 403);
    }
    
    $db->execute("DELETE FROM listings WHERE id = '" . $db->escape($id) . "'");
    logAction('listing_deleted', ['listing_id' => $id]);
    jsonResponse(['message' => 'Listing deleted successfully']);
}

jsonResponse(['error' => 'Method not allowed'], 405);
