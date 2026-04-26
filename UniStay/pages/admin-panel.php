<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

requireAdmin();
$user = getCurrentUser();

startPage('Admin Panel - UniStay');

$db = Database::getInstance();

// Get statistics
$stats = $db->fetchOne("
    SELECT 
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT COUNT(*) FROM listings) as total_listings,
        (SELECT COUNT(*) FROM listings WHERE verification_status = 'verified') as verified_listings,
        (SELECT COUNT(*) FROM listings WHERE verification_status = 'pending') as pending_listings,
        (SELECT COUNT(*) FROM reviews) as total_reviews,
        (SELECT COUNT(*) FROM inquiries) as total_inquiries,
        (SELECT AVG(rating) FROM reviews) as avg_rating
");

// Get pending listings
$pendingListings = $db->fetchAll("SELECT * FROM listings WHERE verification_status = 'pending' ORDER BY created_at DESC LIMIT 10");

// Get reports
$reports = $db->fetchAll("SELECT * FROM reports WHERE status = 'pending' ORDER BY created_at DESC LIMIT 10");

// Get users
$users = $db->fetchAll("SELECT * FROM users ORDER BY created_at DESC LIMIT 20");
?>

<div class="container py-8">
    <h1 class="text-3xl font-bold mb-8">Admin Panel</h1>
    
    <!-- Statistics -->
    <div class="grid grid-4 gap-6 mb-8">
        <div class="card text-center">
            <div class="text-3xl font-bold text-blue-600"><?php echo $stats['total_users'] ?? 0; ?></div>
            <p class="text-gray-600">Total Users</p>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-green-600"><?php echo $stats['total_listings'] ?? 0; ?></div>
            <p class="text-gray-600">Total Listings</p>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-yellow-600"><?php echo $stats['pending_listings'] ?? 0; ?></div>
            <p class="text-gray-600">Pending Verification</p>
        </div>
        <div class="card text-center">
            <div class="text-3xl font-bold text-orange-600"><?php echo $stats['total_inquiries'] ?? 0; ?></div>
            <p class="text-gray-600">Total Inquiries</p>
        </div>
    </div>
    
    <div class="grid grid-2 gap-8 mb-8">
        <!-- Pending Listings -->
        <div class="card">
            <h2 class="text-2xl font-bold mb-4">Pending Listings for Verification</h2>
            
            <?php if (empty($pendingListings)) { ?>
                <p class="text-gray-600 text-center py-8">No pending listings</p>
            <?php } else { ?>
                <div class="space-y-3">
                    <?php foreach ($pendingListings as $listing) { ?>
                        <div class="border rounded p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold"><a href="/listing/<?php echo $listing['id']; ?>" class="text-blue-600 hover:underline"><?php echo htmlspecialchars($listing['title']); ?></a></h4>
                                    <p class="text-sm text-gray-600"><?php echo htmlspecialchars($listing['address']); ?></p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="/api/admin/listings/<?php echo $listing['id']; ?>/verify" class="btn btn-sm btn-success">Verify</a>
                                    <a href="/api/admin/listings/<?php echo $listing['id']; ?>/reject" class="btn btn-sm btn-danger">Reject</a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
        
        <!-- Reports -->
        <div class="card">
            <h2 class="text-2xl font-bold mb-4">Pending Reports</h2>
            
            <?php if (empty($reports)) { ?>
                <p class="text-gray-600 text-center py-8">No reports</p>
            <?php } else { ?>
                <div class="space-y-3">
                    <?php foreach ($reports as $report) { ?>
                        <div class="border rounded p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold"><?php echo htmlspecialchars($report['reason']); ?></h4>
                                    <p class="text-sm text-gray-600"><?php echo htmlspecialchars($report['description']); ?></p>
                                    <p class="text-sm text-gray-600">Reporter: <?php echo htmlspecialchars($report['reporter_email']); ?></p>
                                </div>
                                <a href="/api/admin/reports/<?php echo $report['id']; ?>/resolve" class="btn btn-sm btn-primary">Resolve</a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
    
    <!-- Users -->
    <div class="card">
        <h2 class="text-2xl font-bold mb-4">Recent Users</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b">
                    <tr>
                        <th class="text-left p-4">Name</th>
                        <th class="text-left p-4">Email</th>
                        <th class="text-left p-4">Role</th>
                        <th class="text-left p-4">University</th>
                        <th class="text-left p-4">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u) { ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4"><?php echo htmlspecialchars($u['name']); ?></td>
                            <td class="p-4"><?php echo htmlspecialchars($u['email']); ?></td>
                            <td class="p-4"><span class="badge badge-primary"><?php echo ucfirst($u['role']); ?></span></td>
                            <td class="p-4"><?php echo htmlspecialchars($u['university'] ?? 'N/A'); ?></td>
                            <td class="p-4"><?php echo formatDate($u['created_at']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php endPage(); ?>
