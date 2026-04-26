<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

requireAuth();
$user = getCurrentUser();

startPage('My Favorites - UniStay');

$db = Database::getInstance();

// Get favorite listings
$favorites = $db->fetchAll("
    SELECT l.* FROM listings l
    INNER JOIN favorites f ON l.id = f.listing_id
    WHERE f.user_email = '" . $db->escape($user['email']) . "'
    ORDER BY f.created_at DESC
");
?>

<div class="container py-8">
    <h1 class="text-3xl font-bold mb-2">My Favorites</h1>
    <p class="text-gray-600 mb-8">Your saved listings</p>
    
    <?php if (empty($favorites)) { ?>
        <div class="card text-center py-12">
            <p class="text-gray-600 text-lg mb-4">You haven't saved any listings yet.</p>
            <a href="/browse" class="btn btn-primary">Browse Listings</a>
        </div>
    <?php } else { ?>
        <div class="grid grid-4 gap-6">
            <?php foreach ($favorites as $listing) {
                renderListingCard($listing);
            } ?>
        </div>
    <?php } ?>
</div>

<?php endPage(); ?>
