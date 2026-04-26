<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

startPage('Browse Accommodation - UniStay');

$db = Database::getInstance();

// Get filters
$search = sanitize(getParam('search', ''));
$university = sanitize(getParam('university', 'all'));
$roomType = sanitize(getParam('room_type', 'all'));
$maxPrice = sanitize(getParam('max_price', ''));
$page = max(1, intval(getParam('page', 1)));
$perPage = 12;

// Build query
$where = "WHERE availability_status = 'available'";

if ($search) {
    $search_escaped = $db->escape($search);
    $where .= " AND (MATCH(title, description, address) AGAINST('$search_escaped' IN BOOLEAN MODE) OR title LIKE '%$search_escaped%' OR address LIKE '%$search_escaped%')";
}

if ($university !== 'all') {
    $university_escaped = $db->escape($university);
    $where .= " AND university = '$university_escaped'";
}

if ($roomType !== 'all') {
    $roomType_escaped = $db->escape($roomType);
    $where .= " AND room_type = '$roomType_escaped'";
}

if ($maxPrice) {
    $maxPrice = intval($maxPrice);
    $where .= " AND price_per_month <= $maxPrice";
}

// Get total count
$countResult = $db->fetchOne("SELECT COUNT(*) as total FROM listings $where");
$total = $countResult['total'] ?? 0;
$pagination = getPaginationData($page, $perPage, $total);

// Get listings
$offset = $pagination['offset'];
$listings = $db->fetchAll("SELECT * FROM listings $where ORDER BY created_at DESC LIMIT $offset, $perPage");
?>

<div class="container py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold">Browse Accommodation</h1>
            <p class="text-gray-600"><?php echo $total; ?> listings found</p>
        </div>
    </div>
    
    <div class="grid grid-4 gap-8">
        <!-- Sidebar Filters -->
        <aside class="col-span-1">
            <div class="card">
                <h2 class="text-xl font-bold mb-6">Filters</h2>
                
                <form method="GET" class="space-y-4">
                    <!-- Search -->
                    <div class="form-group">
                        <label for="search">Search</label>
                        <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Address or name...">
                    </div>
                    
                    <!-- University -->
                    <div class="form-group">
                        <label for="university">University</label>
                        <select id="university" name="university">
                            <option value="all">All Universities</option>
                            <?php
                            foreach (UNIVERSITIES as $uni) {
                                $selected = $university === $uni ? 'selected' : '';
                                echo "<option value=\"" . htmlspecialchars($uni) . "\" $selected>" . htmlspecialchars($uni) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <!-- Room Type -->
                    <div class="form-group">
                        <label for="room_type">Room Type</label>
                        <select id="room_type" name="room_type">
                            <option value="all">All Types</option>
                            <?php
                            foreach (ROOM_TYPES as $key => $val) {
                                $selected = $roomType === $key ? 'selected' : '';
                                echo "<option value=\"$key\" $selected>" . htmlspecialchars($val) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <!-- Max Price -->
                    <div class="form-group">
                        <label for="max_price">Max Price (R)</label>
                        <input type="number" id="max_price" name="max_price" value="<?php echo htmlspecialchars($maxPrice); ?>" placeholder="5000">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-full">Apply Filters</button>
                    <a href="/browse" class="btn btn-outline w-full text-center">Clear Filters</a>
                </form>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="col-span-3">
            <?php if (empty($listings)) { ?>
                <div class="card text-center py-12">
                    <p class="text-gray-600 text-lg">No listings found. Try adjusting your filters.</p>
                    <a href="/browse" class="btn btn-primary mt-4">Clear Filters</a>
                </div>
            <?php } else { ?>
                <div class="grid grid-3 gap-6">
                    <?php
                    foreach ($listings as $listing) {
                        renderListingCard($listing);
                    }
                    ?>
                </div>
                
                <?php renderPagination($pagination, '/browse?search=' . urlencode($search) . '&university=' . urlencode($university) . '&room_type=' . urlencode($roomType) . '&max_price=' . urlencode($maxPrice)); ?>
            <?php } ?>
        </main>
    </div>
</div>

<?php endPage(); ?>
