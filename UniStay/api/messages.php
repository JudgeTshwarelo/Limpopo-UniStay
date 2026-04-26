<?php
// Messages API

$db = Database::getInstance();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    requireAuth();
    $user = getCurrentUser();
    
    $data = getJsonBody() ?? $_POST;
    $receiverEmail = $data['receiver_email'] ?? '';
    $content = $data['content'] ?? '';
    $subject = $data['subject'] ?? '';
    
    if (!$receiverEmail || !$content) {
        jsonResponse(['error' => 'receiver_email and content required'], 400);
    }
    
    $id = generateId();
    $db->execute("INSERT INTO messages (id, sender_email, receiver_email, subject, content) 
        VALUES ('$id', '" . $db->escape($user['email']) . "', '" . $db->escape($receiverEmail) . "', '" . $db->escape($subject) . "', '" . $db->escape($content) . "')");
    
    logAction('message_sent', ['receiver' => $receiverEmail]);
    jsonResponse(['id' => $id, 'message' => 'Message sent successfully'], 201);
}

if ($method === 'GET') {
    requireAuth();
    $user = getCurrentUser();
    
    $contact = getParam('contact', '');
    
    if ($contact) {
        $messages = $db->fetchAll("
            SELECT * FROM messages
            WHERE (sender_email = '" . $db->escape($user['email']) . "' AND receiver_email = '" . $db->escape($contact) . "') OR
                  (receiver_email = '" . $db->escape($user['email']) . "' AND sender_email = '" . $db->escape($contact) . "')
            ORDER BY created_at ASC
        ");
        
        // Mark as read
        $db->execute("UPDATE messages SET is_read = TRUE WHERE receiver_email = '" . $db->escape($user['email']) . "' AND sender_email = '" . $db->escape($contact) . "'");
        
        jsonResponse(['data' => $messages]);
    } else {
        jsonResponse(['error' => 'contact required'], 400);
    }
}

jsonResponse(['error' => 'Method not allowed'], 405);
