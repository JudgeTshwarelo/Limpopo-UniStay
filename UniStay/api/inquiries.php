<?php
// Inquiries API

$db = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    requireAuth();
    $user = getCurrentUser();
    
    $data = getJsonBody() ?? $_POST;
    $listingId = $data['listing_id'] ?? '';
    $message = $data['message'] ?? '';
    $inquiryType = $data['inquiry_type'] ?? 'general';
    
    if (!$listingId || !$message) {
        jsonResponse(['error' => 'Invalid inquiry data'], 400);
    }
    
    // Get listing
    $listing = $db->fetchOne("SELECT * FROM listings WHERE id = '" . $db->escape($listingId) . "'");
    if (!$listing) {
        jsonResponse(['error' => 'Listing not found'], 404);
    }
    
    $id = generateId();
    $db->execute("INSERT INTO inquiries (id, listing_id, listing_title, student_email, student_name, landlord_email, message, inquiry_type) 
        VALUES ('$id', '" . $db->escape($listingId) . "', '" . $db->escape($listing['title']) . "', '" . $db->escape($user['email']) . "', '" . $db->escape($user['name']) . "', '" . $db->escape($listing['landlord_email']) . "', '" . $db->escape($message) . "', '" . $db->escape($inquiryType) . "')");
    
    logAction('inquiry_created', ['listing_id' => $listingId, 'inquiry_type' => $inquiryType]);
    jsonResponse(['id' => $id, 'message' => 'Inquiry sent successfully'], 201);
}

if ($method === 'GET') {
    $listingId = getParam('listing_id', '');
    $status = getParam('status', '');
    
    $where = [];
    if ($listingId) $where[] = "listing_id = '" . $db->escape($listingId) . "'";
    if ($status) $where[] = "status = '" . $db->escape($status) . "'";
    
    $whereClause = empty($where) ? '1=1' : implode(' AND ', $where);
    $inquiries = $db->fetchAll("SELECT * FROM inquiries WHERE $whereClause ORDER BY created_at DESC");
    jsonResponse(['data' => $inquiries]);
}

if ($method === 'PUT') {
    requireAuth();
    $user = getCurrentUser();
    
    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $id = trim(str_replace('/UniStay/api/inquiries', '', $requestUri), '/');
    
    // Check ownership or admin
    $inquiry = $db->fetchOne("SELECT * FROM inquiries WHERE id = '" . $db->escape($id) . "'");
    if (!$inquiry || ($inquiry['landlord_email'] !== $user['email'] && $user['role'] !== 'admin')) {
        jsonResponse(['error' => 'Unauthorized'], 403);
    }
    
    $data = getJsonBody() ?? $_POST;
    $status = $data['status'] ?? '';
    
    if (!$status) {
        jsonResponse(['error' => 'Status required'], 400);
    }
    
    $db->execute("UPDATE inquiries SET status = '" . $db->escape($status) . "' WHERE id = '" . $db->escape($id) . "'");
    logAction('inquiry_updated', ['inquiry_id' => $id, 'status' => $status]);
    jsonResponse(['message' => 'Inquiry updated successfully']);
}

jsonResponse(['error' => 'Method not allowed'], 405);
