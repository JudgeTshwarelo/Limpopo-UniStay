<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../classes/Database.php';

requireAuth();
$user = getCurrentUser();

// Only landlords and admin can add properties
if ($user['role'] !== 'landlord' && $user['role'] !== 'admin') {
    http_response_code(403);
    startPage('Access Denied');
    echo '<div class="container py-20"><div class="card text-center"><p class="text-gray-600">You must be a landlord to add properties.</p></div></div>';
    endPage();
    exit;
}

$db = Database::getInstance();

// Get property ID if editing
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestUri = str_replace('/UniStay', '', $requestUri);
$id = str_replace('/edit-property/', '', $requestUri);
$isEditing = strpos($_SERVER['REQUEST_URI'], '/edit-property/') !== false;
$property = null;

if ($isEditing && $id) {
    $property = $db->fetchOne("SELECT * FROM listings WHERE id = '" . $db->escape($id) . "' AND landlord_email = '" . $db->escape($user['email']) . "'");
    if (!$property) {
        http_response_code(404);
        startPage('Property Not Found');
        echo '<div class="container py-20"><div class="card text-center"><p class="text-gray-600">Property not found.</p></div></div>';
        endPage();
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = floatval($_POST['price_per_month'] ?? 0);
    $roomType = sanitize($_POST['room_type'] ?? '');
    $university = sanitize($_POST['university'] ?? '');
    $distance = floatval($_POST['distance_from_campus'] ?? 0);
    $address = sanitize($_POST['address'] ?? '');
    $lat = floatval($_POST['latitude'] ?? 0);
    $lon = floatval($_POST['longitude'] ?? 0);
    $roomsAvailable = intval($_POST['rooms_available'] ?? 1);
    
    if (!$title || !$description || $price <= 0 || !$roomType || !$university || !$address) {
        setFlash('error', 'Please fill in all required fields');
    } else {
        if ($isEditing && $property) {
            $db->execute("UPDATE listings SET 
                title = '" . $db->escape($title) . "',
                description = '" . $db->escape($description) . "',
                price_per_month = $price,
                room_type = '" . $db->escape($roomType) . "',
                university = '" . $db->escape($university) . "',
                distance_from_campus = $distance,
                address = '" . $db->escape($address) . "',
                latitude = $lat,
                longitude = $lon,
                rooms_available = $roomsAvailable
                WHERE id = '" . $db->escape($id) . "'");
            setFlash('success', 'Property updated successfully!');
        } else {
            $propertyId = generateId();
            $db->execute("INSERT INTO listings (id, landlord_email, title, description, price_per_month, room_type, university, distance_from_campus, address, latitude, longitude, rooms_available) 
                VALUES ('$propertyId', '" . $db->escape($user['email']) . "', '" . $db->escape($title) . "', '" . $db->escape($description) . "', $price, '" . $db->escape($roomType) . "', '" . $db->escape($university) . "', $distance, '" . $db->escape($address) . "', $lat, $lon, $roomsAvailable)");
            setFlash('success', 'Property added successfully!');
        }
        redirect($isEditing ? '/dashboard' : '/dashboard');
    }
}

$pageTitle = $isEditing ? 'Edit Property' : 'Add New Property';
startPage($pageTitle . ' - UniStay');
?>

<div class="container py-8">
    <div class="max-w-2xl">
        <h1 class="text-3xl font-bold mb-8"><?php echo $pageTitle; ?></h1>
        
        <div class="card">
            <form method="POST" class="space-y-6">
                <div class="grid grid-2 gap-6">
                    <?php renderFormField('title', 'Property Title', $property['title'] ?? '', 'text', true); ?>
                    <?php renderFormField('price_per_month', 'Monthly Rent (R)', $property['price_per_month'] ?? '', 'number', true); ?>
                </div>
                
                <div class="form-group">
                    <label for="description" class="block font-semibold mb-2">Description <span class="text-red-600">*</span></label>
                    <textarea id="description" name="description" required><?php echo htmlspecialchars($property['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="grid grid-2 gap-6">
                    <?php renderFormField('room_type', 'Room Type', $property['room_type'] ?? '', 'select', true, ROOM_TYPES); ?>
                    <?php renderFormField('university', 'Nearest University', $property['university'] ?? '', 'select', true, array_combine(UNIVERSITIES, UNIVERSITIES)); ?>
                </div>
                
                <div class="grid grid-3 gap-6">
                    <?php renderFormField('distance_from_campus', 'Distance from Campus (km)', $property['distance_from_campus'] ?? '', 'number', true); ?>
                    <?php renderFormField('rooms_available', 'Rooms Available', $property['rooms_available'] ?? '1', 'number', true); ?>
                    <?php renderFormField('address', 'Address', $property['address'] ?? '', 'text', true); ?>
                </div>
                
                <div class="grid grid-2 gap-6">
                    <?php renderFormField('latitude', 'Latitude', $property['latitude'] ?? '', 'number'); ?>
                    <?php renderFormField('longitude', 'Longitude', $property['longitude'] ?? '', 'number'); ?>
                </div>
                
                <div class="flex gap-4 pt-6 border-t">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $isEditing ? 'Update Property' : 'Add Property'; ?>
                    </button>
                    <a href="/dashboard" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php endPage(); ?>
