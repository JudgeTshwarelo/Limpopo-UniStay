<?php
// Reusable UI components

// Render listing card
function renderListingCard($listing) {
    $image = !empty($listing['image_url']) ? htmlspecialchars($listing['image_url']) : 'https://via.placeholder.com/400x300';
    $id = htmlspecialchars($listing['id']);
    $title = htmlspecialchars($listing['title']);
    $price = formatPrice($listing['price_per_month']);
    $address = htmlspecialchars($listing['address']);
    $university = htmlspecialchars($listing['university']);
    $roomType = htmlspecialchars(ROOM_TYPES[$listing['room_type']] ?? $listing['room_type']);
    $rating = isset($listing['avg_rating']) ? number_format($listing['avg_rating'], 1) : '5.0';
    $verified = $listing['verification_status'] === 'verified' ? 'verified' : '';
    
    ?>
    <a href="/listing/<?php echo $id; ?>" class="block group">
        <div class="rounded-lg overflow-hidden border border-gray-200 hover:border-blue-500 transition-all hover:shadow-lg">
            <div class="aspect-video bg-gray-100 overflow-hidden relative">
                <img src="<?php echo $image; ?>" alt="<?php echo $title; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                <?php if ($verified) { ?>
                    <div class="absolute top-2 right-2 bg-green-500 text-white px-2 py-1 rounded text-xs font-semibold">✓ Verified</div>
                <?php } ?>
            </div>
            <div class="p-4">
                <h3 class="font-semibold text-lg text-gray-900 group-hover:text-blue-600 mb-1"><?php echo $title; ?></h3>
                <p class="text-sm text-gray-600 mb-2"><?php echo $address; ?></p>
                <div class="flex justify-between items-center mb-3">
                    <span class="text-lg font-bold text-blue-600"><?php echo $price; ?></span>
                    <div class="flex items-center gap-1">
                        <span class="text-yellow-500">★</span>
                        <span class="text-sm font-semibold"><?php echo $rating; ?></span>
                    </div>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <span class="text-xs bg-gray-100 px-2 py-1 rounded"><?php echo $roomType; ?></span>
                    <span class="text-xs bg-blue-50 text-blue-700 px-2 py-1 rounded"><?php echo $university; ?></span>
                </div>
            </div>
        </div>
    </a>
    <?php
}

// Render button
function renderButton($text, $url = '', $variant = 'primary', $class = '') {
    $baseClass = 'px-4 py-2 rounded font-semibold transition-colors';
    $variantClass = match($variant) {
        'primary' => 'bg-blue-600 text-white hover:bg-blue-700',
        'secondary' => 'bg-gray-200 text-gray-900 hover:bg-gray-300',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'success' => 'bg-green-600 text-white hover:bg-green-700',
        default => 'bg-gray-200 text-gray-900'
    };
    
    if ($url) {
        echo "<a href=\"$url\" class=\"$baseClass $variantClass $class\">$text</a>";
    } else {
        echo "<button class=\"$baseClass $variantClass $class\">$text</button>";
    }
}

// Render badge
function renderBadge($text, $type = 'default') {
    $typeClass = match($type) {
        'success' => 'bg-green-100 text-green-800',
        'error' => 'bg-red-100 text-red-800',
        'warning' => 'bg-yellow-100 text-yellow-800',
        'info' => 'bg-blue-100 text-blue-800',
        default => 'bg-gray-100 text-gray-800'
    };
    
    echo "<span class=\"inline-block px-3 py-1 rounded-full text-sm font-medium $typeClass\">" . htmlspecialchars($text) . "</span>";
}

// Render alert
function renderAlert($message, $type = 'info') {
    $typeClass = match($type) {
        'success' => 'bg-green-50 border-green-200 text-green-800',
        'error' => 'bg-red-50 border-red-200 text-red-800',
        'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
        default => 'bg-blue-50 border-blue-200 text-blue-800'
    };
    
    echo "<div class=\"border rounded-lg p-4 $typeClass\">" . htmlspecialchars($message) . "</div>";
}

// Render pagination
function renderPagination($pagData, $baseUrl) {
    $page = $pagData['page'];
    $totalPages = $pagData['totalPages'];
    
    if ($totalPages <= 1) return;
    
    echo '<div class="flex justify-center gap-2 my-6">';
    
    // Previous button
    if ($pagData['hasPrevPage']) {
        echo '<a href="' . $baseUrl . '?page=' . ($page - 1) . '" class="px-3 py-2 border rounded hover:bg-gray-100">Previous</a>';
    }
    
    // Page numbers
    for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++) {
        if ($i === $page) {
            echo '<span class="px-3 py-2 bg-blue-600 text-white rounded">' . $i . '</span>';
        } else {
            echo '<a href="' . $baseUrl . '?page=' . $i . '" class="px-3 py-2 border rounded hover:bg-gray-100">' . $i . '</a>';
        }
    }
    
    // Next button
    if ($pagData['hasNextPage']) {
        echo '<a href="' . $baseUrl . '?page=' . ($page + 1) . '" class="px-3 py-2 border rounded hover:bg-gray-100">Next</a>';
    }
    
    echo '</div>';
}

// Render filter input
function renderFilterInput($name, $label, $value = '', $options = []) {
    $value = htmlspecialchars($value);
    echo '<div class="mb-4">';
    echo '<label class="block text-sm font-semibold mb-2">' . htmlspecialchars($label) . '</label>';
    
    if (!empty($options)) {
        echo '<select name="' . htmlspecialchars($name) . '" class="w-full border rounded px-3 py-2">';
        foreach ($options as $key => $val) {
            $selected = $value === $key ? 'selected' : '';
            echo '<option value="' . htmlspecialchars($key) . '" ' . $selected . '>' . htmlspecialchars($val) . '</option>';
        }
        echo '</select>';
    } else {
        echo '<input type="text" name="' . htmlspecialchars($name) . '" value="' . $value . '" class="w-full border rounded px-3 py-2">';
    }
    
    echo '</div>';
}

// Render review
function renderReview($review) {
    $author = htmlspecialchars($review['reviewer_name']);
    $rating = intval($review['rating']);
    $comment = htmlspecialchars($review['comment']);
    $date = formatDate($review['created_date']);
    
    $stars = '';
    for ($i = 0; $i < 5; $i++) {
        $stars .= $i < $rating ? '★' : '☆';
    }
    
    ?>
    <div class="border-b pb-4 mb-4">
        <div class="flex justify-between items-start mb-2">
            <div>
                <h4 class="font-semibold"><?php echo $author; ?></h4>
                <p class="text-sm text-gray-600"><?php echo $date; ?></p>
            </div>
            <div class="text-yellow-500 text-lg"><?php echo $stars; ?></div>
        </div>
        <p class="text-gray-700"><?php echo $comment; ?></p>
    </div>
    <?php
}

// Render form field
function renderFormField($name, $label, $value = '', $type = 'text', $required = false, $options = []) {
    $value = htmlspecialchars($value);
    $reqAttr = $required ? 'required' : '';
    
    echo '<div class="mb-4">';
    echo '<label for="' . htmlspecialchars($name) . '" class="block text-sm font-semibold mb-2">';
    echo htmlspecialchars($label);
    if ($required) echo '<span class="text-red-600">*</span>';
    echo '</label>';
    
    if ($type === 'textarea') {
        echo '<textarea id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '" class="w-full border rounded px-3 py-2" rows="4" ' . $reqAttr . '>' . $value . '</textarea>';
    } elseif ($type === 'select') {
        echo '<select id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '" class="w-full border rounded px-3 py-2" ' . $reqAttr . '>';
        echo '<option value="">Select...</option>';
        foreach ($options as $key => $val) {
            $selected = $value === $key ? 'selected' : '';
            echo '<option value="' . htmlspecialchars($key) . '" ' . $selected . '>' . htmlspecialchars($val) . '</option>';
        }
        echo '</select>';
    } else {
        echo '<input type="' . htmlspecialchars($type) . '" id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '" value="' . $value . '" class="w-full border rounded px-3 py-2" ' . $reqAttr . '>';
    }
    
    echo '</div>';
}
