<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

requireAuth();
$user = getCurrentUser();

startPage('Messages - UniStay');

$db = Database::getInstance();

// Get conversations
$conversations = $db->fetchAll("
    SELECT DISTINCT 
        CASE 
            WHEN sender_email = '" . $db->escape($user['email']) . "' THEN receiver_email
            ELSE sender_email
        END as contact_email,
        MAX(created_at) as last_message_date,
        (SELECT COUNT(*) FROM messages m2 WHERE 
            ((m2.sender_email = '" . $db->escape($user['email']) . "' AND m2.receiver_email = contact_email) OR
             (m2.receiver_email = '" . $db->escape($user['email']) . "' AND m2.sender_email = contact_email)) AND
             m2.is_read = FALSE AND m2.receiver_email = '" . $db->escape($user['email']) . "') as unread_count
    FROM messages
    WHERE sender_email = '" . $db->escape($user['email']) . "' OR receiver_email = '" . $db->escape($user['email']) . "'
    ORDER BY last_message_date DESC
");

$selectedContact = sanitize(getParam('contact', ''));
$messages = [];

if ($selectedContact) {
    $messages = $db->fetchAll("
        SELECT * FROM messages
        WHERE (sender_email = '" . $db->escape($user['email']) . "' AND receiver_email = '" . $db->escape($selectedContact) . "') OR
              (receiver_email = '" . $db->escape($user['email']) . "' AND sender_email = '" . $db->escape($selectedContact) . "')
        ORDER BY created_at ASC
    ");
    
    // Mark as read
    $db->execute("UPDATE messages SET is_read = TRUE WHERE receiver_email = '" . $db->escape($user['email']) . "' AND sender_email = '" . $db->escape($selectedContact) . "'");
}
?>

<div class="container py-8">
    <h1 class="text-3xl font-bold mb-8">Messages</h1>
    
    <div class="grid grid-4 gap-6">
        <!-- Conversations List -->
        <aside class="col-span-1">
            <div class="card">
                <h2 class="font-bold mb-4">Conversations</h2>
                <div class="space-y-2">
                    <?php if (empty($conversations)) { ?>
                        <p class="text-gray-600 text-sm">No conversations yet</p>
                    <?php } else { ?>
                        <?php foreach ($conversations as $conv) {
                            $contact = htmlspecialchars($conv['contact_email']);
                            $isActive = $selectedContact === $contact ? 'bg-blue-50 border-blue-600' : '';
                            $unread = intval($conv['unread_count'] ?? 0);
                            ?>
                            <a href="?contact=<?php echo urlencode($contact); ?>" class="block p-3 rounded border transition <?php echo $isActive; ?> hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <p class="font-semibold text-sm"><?php echo $contact; ?></p>
                                    <?php if ($unread > 0) { ?>
                                        <span class="badge badge-primary"><?php echo $unread; ?></span>
                                    <?php } ?>
                                </div>
                                <p class="text-xs text-gray-600 mt-1"><?php echo formatDate($conv['last_message_date']); ?></p>
                            </a>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </aside>
        
        <!-- Messages -->
        <main class="col-span-3">
            <?php if ($selectedContact) { ?>
                <div class="card" style="height: 600px; display: flex; flex-direction: column;">
                    <div class="border-b pb-4 mb-4">
                        <h2 class="font-bold text-lg"><?php echo htmlspecialchars($selectedContact); ?></h2>
                    </div>
                    
                    <div class="flex-1 overflow-y-auto mb-4 space-y-4">
                        <?php foreach ($messages as $msg) { ?>
                            <div class="<?php echo $msg['sender_email'] === $user['email'] ? 'text-right' : 'text-left'; ?>">
                                <div class="inline-block max-w-xs p-3 rounded-lg <?php echo $msg['sender_email'] === $user['email'] ? 'bg-blue-600 text-white' : 'bg-gray-100'; ?>">
                                    <p><?php echo htmlspecialchars($msg['content']); ?></p>
                                    <p class="text-xs mt-1 <?php echo $msg['sender_email'] === $user['email'] ? 'text-blue-100' : 'text-gray-600'; ?>">
                                        <?php echo formatDate($msg['created_at']); ?>
                                    </p>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    
                    <form method="POST" action="/api/messages" class="flex gap-2">
                        <input type="hidden" name="receiver_email" value="<?php echo htmlspecialchars($selectedContact); ?>">
                        <textarea name="content" class="flex-1" rows="2" placeholder="Type your message..." required></textarea>
                        <button type="submit" class="btn btn-primary">Send</button>
                    </form>
                </div>
            <?php } else { ?>
                <div class="card text-center py-12">
                    <p class="text-gray-600">Select a conversation to view messages</p>
                </div>
            <?php } ?>
        </main>
    </div>
</div>

<?php endPage(); ?>
