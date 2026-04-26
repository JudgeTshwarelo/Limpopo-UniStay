<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

// Get listing ID from URL
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = str_replace('/UniStay', '', $requestUri);
$id = htmlspecialchars(str_replace('/listing/', '', $requestUri));

$db = Database::getInstance();

// Get listing
$listing = $db->fetchOne("SELECT * FROM listings WHERE id = '" . $db->escape($id) . "'");

if (!$listing) {
    http_response_code(404);
    startPage('Listing Not Found - UniStay');
    echo '<div class="container py-20 text-center"><h1 class="text-3xl font-bold mb-4">Listing Not Found</h1><p class="text-gray-600 mb-4">This listing no longer exists or has been removed.</p><a href="/browse" class="btn btn-primary">Back to Browse</a></div>';
    endPage();
    exit;
}

// Get reviews
$reviews = $db->fetchAll("SELECT * FROM reviews WHERE listing_id = '" . $db->escape($id) . "' ORDER BY created_at DESC");

// Calculate average rating
$avgRating = 0;
if (!empty($reviews)) {
    $total = array_sum(array_column($reviews, 'rating'));
    $avgRating = number_format($total / count($reviews), 1);
}

// Get favorites count
$favCount = $db->fetchOne("SELECT COUNT(*) as count FROM favorites WHERE listing_id = '" . $db->escape($id) . "'");

$user = getCurrentUser();
$isFavorited = false;
if ($user && !empty($favCount)) {
    $favCheck = $db->fetchOne("SELECT id FROM favorites WHERE listing_id = '" . $db->escape($id) . "' AND user_email = '" . $db->escape($user['email']) . "'");
    $isFavorited = (bool)$favCheck;
}

startPage(htmlspecialchars($listing['title']) . ' - UniStay');

$image = htmlspecialchars($listing['image_url'] ?? 'https://via.placeholder.com/1200x600');
$title = htmlspecialchars($listing['title']);
$description = htmlspecialchars($listing['description']);
$price = formatPrice($listing['price_per_month']);
$address = htmlspecialchars($listing['address']);
$university = htmlspecialchars($listing['university']);
$roomType = htmlspecialchars(ROOM_TYPES[$listing['room_type']] ?? $listing['room_type']);
$distance = htmlspecialchars($listing['distance_from_campus']);
$landlordEmail = htmlspecialchars($listing['landlord_email']);
$verified = $listing['verification_status'] === 'verified';
?>

<div class="container py-8">
    <div class="grid grid-3 gap-8">
        <!-- Main Content -->
        <main class="col-span-2">
            <!-- Hero Image -->
            <div class="rounded-lg overflow-hidden mb-6">
                <img src="<?php echo $image; ?>" alt="<?php echo $title; ?>" class="w-full h-96 object-cover">
            </div>
            
            <!-- Title and Basic Info -->
            <div class="card mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold mb-2"><?php echo $title; ?></h1>
                        <div class="flex gap-4 text-gray-600 mb-4">
                            <span>📍 <?php echo $address; ?></span>
                            <span>🎓 <?php echo $university; ?></span>
                            <span>⏳ <?php echo $distance; ?> km from campus</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-4xl font-bold text-blue-600 mb-2"><?php echo $price; ?></div>
                        <p class="text-gray-600">Per month</p>
                    </div>
                </div>
                
                <div class="flex gap-2 mb-4">
                    <span class="badge badge-primary"><?php echo $roomType; ?></span>
                    <?php if ($verified) { ?>
                        <span class="badge badge-success">✓ Verified</span>
                    <?php } ?>
                    <?php if (!empty($reviews)) { ?>
                        <span class="badge badge-primary">⭐ <?php echo $avgRating; ?> (<?php echo count($reviews); ?> reviews)</span>
                    <?php } ?>
                </div>
                
                <div class="flex gap-4">
                    <?php if ($user && $user['role'] === 'student') { ?>
                        <form action="/api/favorites" method="POST" class="inline">
                            <input type="hidden" name="listing_id" value="<?php echo $id; ?>">
                            <button type="submit" class="btn <?php echo $isFavorited ? 'btn-danger' : 'btn-outline'; ?>">
                                <?php echo $isFavorited ? '❤️ Unfavorite' : '🤍 Add to Favorites'; ?>
                            </button>
                        </form>
                    <?php } ?>
                    <a href="mailto:<?php echo $landlordEmail; ?>" class="btn btn-primary">📧 Contact Landlord</a>
                </div>
            </div>
            
            <!-- Description -->
            <div class="card mb-6">
                <h2 class="text-2xl font-bold mb-4">Description</h2>
                <p class="text-gray-700 whitespace-pre-line"><?php echo $description; ?></p>
            </div>
            
            <!-- Amenities -->
            <?php if (!empty($listing['amenities'])) {
                $amenities = json_decode($listing['amenities'], true) ?? [];
                if (!empty($amenities)) {
            ?>
            <div class="card mb-6">
                <h2 class="text-2xl font-bold mb-4">Amenities</h2>
                <div class="grid grid-2 gap-3">
                    <?php
                    foreach ($amenities as $amenity) {
                        echo '<div class="flex items-center gap-2"><span class="text-lg">✓</span><span>' . htmlspecialchars($amenity) . '</span></div>';
                    }
                    ?>
                </div>
            </div>
            <?php }} ?>
            
            <!-- Reviews Section -->
            <div class="card">
                <h2 class="text-2xl font-bold mb-6">Reviews</h2>
                
                <?php if (empty($reviews)) { ?>
                    <p class="text-gray-600 text-center py-8">No reviews yet. Be the first to review!</p>
                <?php } else { ?>
                    <div class="space-y-4">
                        <?php
                        foreach ($reviews as $review) {
                            renderReview($review);
                        }
                        ?>
                    </div>
                <?php } ?>
                
                <?php if ($user && $user['role'] === 'student') { ?>
                    <div class="mt-8 pt-8 border-t">
                        <h3 class="text-xl font-bold mb-4">Leave a Review</h3>
                        <form action="/api/reviews" method="POST" class="space-y-4">
                            <input type="hidden" name="listing_id" value="<?php echo $id; ?>">
                            
                            <div class="form-group">
                                <label for="rating">Rating</label>
                                <select id="rating" name="rating" required>
                                    <option value="">Select rating...</option>
                                    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                    <option value="4">⭐⭐⭐⭐ Good</option>
                                    <option value="3">⭐⭐⭐ Average</option>
                                    <option value="2">⭐⭐ Poor</option>
                                    <option value="1">⭐ Terrible</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="comment">Your Review</label>
                                <textarea id="comment" name="comment" required placeholder="Share your experience..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Post Review</button>
                        </form>
                    </div>
                <?php } ?>
            </div>
        </main>
        
        <!-- Sidebar -->
        <aside class="col-span-1">
            <!-- Quick Info -->
            <div class="card mb-6 sticky top-20">
                <h2 class="text-xl font-bold mb-4">Quick Info</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Room Type:</span>
                        <span class="font-semibold"><?php echo $roomType; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">University:</span>
                        <span class="font-semibold"><?php echo $university; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Distance:</span>
                        <span class="font-semibold"><?php echo $distance; ?> km</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Rooms Available:</span>
                        <span class="font-semibold"><?php echo $listing['rooms_available']; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="font-semibold text-green-600"><?php echo ucfirst($listing['availability_status']); ?></span>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t space-y-3">
                    <a href="mailto:<?php echo $landlordEmail; ?>" class="btn btn-primary w-full text-center">📧 Message Landlord</a>
                    <a href="/browse" class="btn btn-outline w-full text-center">← Back to Browse</a>
                </div>
            </div>
            
            <!-- Report -->
            <div class="card">
                <p class="text-sm text-gray-600 mb-4">See something wrong with this listing?</p>
                <a href="/api/report?listing_id=<?php echo $id; ?>" class="btn btn-outline w-full text-center">⚠️ Report Listing</a>
            </div>
        </aside>
    </div>
</div>

<?php endPage(); ?>
