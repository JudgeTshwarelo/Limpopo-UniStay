<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

requireAuth();
$user = getCurrentUser();

// Only landlords can access
if ($user['role'] !== 'landlord' && $user['role'] !== 'admin') {
    http_response_code(403);
    startPage('Access Denied');
    echo '<div class="container py-20 text-center"><h1 class="text-3xl font-bold mb-4">Access Denied</h1><p class="text-gray-600 mb-4">You must be a landlord to access this page.</p></div>';
    endPage();
    exit;
}

startPage('Landlord Dashboard - UniStay');

$db = Database::getInstance();

// Get landlord's listings
$listings = $db->fetchAll("SELECT * FROM listings WHERE landlord_email = '" . $db->escape($user['email']) . "' ORDER BY created_at DESC");

// Get inquiries
$inquiries = $db->fetchAll("
    SELECT i.*, COUNT(DISTINCT i.id) as count FROM inquiries i
    INNER JOIN listings l ON i.listing_id = l.id
    WHERE l.landlord_email = '" . $db->escape($user['email']) . "'
    GROUP BY i.listing_id
    ORDER BY i.created_at DESC
");

// Get statistics
$stats = $db->fetchOne("
    SELECT 
        COUNT(DISTINCT l.id) as total_listings,
        COUNT(DISTINCT f.id) as total_favorites,
        COUNT(DISTINCT i.id) as total_inquiries,
        AVG(r.rating) as avg_rating
    FROM listings l
    LEFT JOIN favorites f ON l.id = f.listing_id
    LEFT JOIN inquiries i ON l.id = i.listing_id
    LEFT JOIN reviews r ON l.id = r.listing_id
    WHERE l.landlord_email = '" . $db->escape($user['email']) . "'
");
?>

<div class="container py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Landlord Dashboard</h1>
        <a href="/add-property" class="btn btn-primary">+ Add New Property</a>
    </div>
    
    <!-- Statistics -->
    <div class="grid grid-4 gap-6 mb-8">
        <div class="card text-center">
            <div class="text-3xl font-bold text-blue-600"><?php echo $stats['total_listings'] ?? 0; ?></div>
            <p class="text-gray-600">Total Listings</p>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-green-600"><?php echo $stats['total_favorites'] ?? 0; ?></div>
            <p class="text-gray-600">Favorites</p>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-orange-600"><?php echo $stats['total_inquiries'] ?? 0; ?></div>
            <p class="text-gray-600">Inquiries</p>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-yellow-600">
                <?php echo isset($stats['avg_rating']) ? number_format($stats['avg_rating'], 1) : 'N/A'; ?>/5
            </div>
            <p class="text-gray-600">Avg Rating</p>
        </div>
    </div>
    
    <!-- Listings -->
    <div class="card mb-8">
        <h2 class="text-2xl font-bold mb-6">Your Listings</h2>
        
        <?php if (empty($listings)) { ?>
            <p class="text-gray-600 text-center py-8">You haven't added any properties yet.</p>
        <?php } else { ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b">
                        <tr>
                            <th class="text-left p-4">Title</th>
                            <th class="text-left p-4">Price</th>
                            <th class="text-left p-4">Status</th>
                            <th class="text-left p-4">Verification</th>
                            <th class="text-left p-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listings as $listing) { ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">
                                    <a href="/listing/<?php echo $listing['id']; ?>" class="text-blue-600 hover:underline">
                                        <?php echo htmlspecialchars($listing['title']); ?>
                                    </a>
                                </td>
                                <td class="p-4"><?php echo formatPrice($listing['price_per_month']); ?></td>
                                <td class="p-4">
                                    <span class="badge <?php echo $listing['availability_status'] === 'available' ? 'badge-success' : 'badge-warning'; ?>">
                                        <?php echo ucfirst($listing['availability_status']); ?>
                                    </span>
                                </td>
                                <td class="p-4">
                                    <span class="badge badge-<?php echo $listing['verification_status'] === 'verified' ? 'success' : ($listing['verification_status'] === 'pending' ? 'warning' : 'danger'); ?>">
                                        <?php echo ucfirst($listing['verification_status']); ?>
                                    </span>
                                </td>
                                <td class="p-4">
                                    <a href="/edit-property/<?php echo $listing['id']; ?>" class="text-blue-600 hover:underline">Edit</a>
                                    <a href="/api/listings/<?php echo $listing['id']; ?>" class="text-red-600 hover:underline ml-4" onclick="return confirm('Delete this listing?')">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
    
    <!-- Recent Inquiries -->
    <div class="card">
        <h2 class="text-2xl font-bold mb-6">Recent Inquiries</h2>
        
        <?php if (empty($inquiries)) { ?>
            <p class="text-gray-600 text-center py-8">No inquiries yet</p>
        <?php } else { ?>
            <div class="space-y-4">
                <?php foreach (array_slice($inquiries, 0, 10) as $inquiry) { ?>
                    <div class="border rounded p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-semibold"><?php echo htmlspecialchars($inquiry['student_name'] ?? $inquiry['student_email']); ?></h4>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($inquiry['listing_title']); ?></p>
                                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($inquiry['message']); ?></p>
                            </div>
                            <span class="badge badge-<?php echo $inquiry['status'] === 'approved' ? 'success' : ($inquiry['status'] === 'pending' ? 'warning' : 'danger'); ?>">
                                <?php echo ucfirst($inquiry['status']); ?>
                            </span>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>

<?php endPage(); ?>
