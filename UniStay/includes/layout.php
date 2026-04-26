<?php
// Main layout template

function renderHeader($title = 'UniStay') {
    $user = getCurrentUser();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title); ?> - UniStay</title>
        <link rel="stylesheet" href="/css/main.css">
    </head>
    <body>
        <header class="bg-white border-b sticky top-0 z-50">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2 font-bold text-xl text-blue-600">
                    <span class="text-2xl">🏠</span>
                    UniStay
                </a>
                
                <div class="flex-1 max-w-md mx-4">
                    <form action="/browse" method="GET" class="relative">
                        <input type="text" name="search" placeholder="Search accommodation..." class="w-full border rounded-lg px-4 py-2 text-sm" value="<?php echo htmlspecialchars(getParam('search', '')); ?>">
                    </form>
                </div>
                
                <div class="flex items-center gap-4">
                    <a href="/browse" class="text-gray-700 hover:text-blue-600">Browse</a>
                    
                    <?php if ($user) { ?>
                        <a href="/favorites" class="text-gray-700 hover:text-blue-600">Favorites</a>
                        <a href="/messages" class="text-gray-700 hover:text-blue-600">Messages</a>
                        
                        <?php if ($user['role'] === 'landlord' || $user['role'] === 'admin') { ?>
                            <a href="/dashboard" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                        <?php } ?>
                        
                        <?php if ($user['role'] === 'admin') { ?>
                            <a href="/admin" class="text-gray-700 hover:text-blue-600">Admin</a>
                        <?php } ?>
                        
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-gray-700">
                                <img src="<?php echo htmlspecialchars($user['avatar_url'] ?? 'https://via.placeholder.com/32'); ?>" alt="Avatar" class="w-8 h-8 rounded-full">
                                <span><?php echo htmlspecialchars($user['name']); ?></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                            </button>
                            <div class="hidden group-hover:block absolute right-0 mt-2 bg-white border rounded-lg shadow-lg">
                                <a href="/profile" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                                <a href="/settings" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Settings</a>
                                <a href="/logout" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Logout</a>
                            </div>
                        </div>
                    <?php } else { ?>
                        <a href="/login" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Sign In</a>
                    <?php } ?>
                </div>
            </nav>
        </header>
        
        <main class="min-h-screen">
            <?php
            $flash = getFlash();
            if ($flash) {
                $typeClass = match($flash['type']) {
                    'success' => 'bg-green-50 border-green-200 text-green-800',
                    'error' => 'bg-red-50 border-red-200 text-red-800',
                    'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
                    default => 'bg-blue-50 border-blue-200 text-blue-800'
                };
                echo "<div class=\"border rounded-lg p-4 m-4 $typeClass\">" . htmlspecialchars($flash['message']) . "</div>";
            }
            ?>
    <?php
}

function renderFooter() {
    ?>
        </main>
        
        <footer class="bg-gray-900 text-gray-300 py-12 mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <h3 class="font-bold text-lg text-white mb-4">UniStay</h3>
                        <p class="text-sm">Find your perfect student home near campus. Verified listings, no scams.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white mb-4">Company</h4>
                        <ul class="text-sm space-y-2">
                            <li><a href="#" class="hover:text-white">About Us</a></li>
                            <li><a href="#" class="hover:text-white">Contact</a></li>
                            <li><a href="#" class="hover:text-white">Blog</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white mb-4">Support</h4>
                        <ul class="text-sm space-y-2">
                            <li><a href="#" class="hover:text-white">Help Center</a></li>
                            <li><a href="#" class="hover:text-white">Safety</a></li>
                            <li><a href="#" class="hover:text-white">Community Guidelines</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold text-white mb-4">Legal</h4>
                        <ul class="text-sm space-y-2">
                            <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                            <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-white">Cookie Policy</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-gray-700 pt-8 text-center text-sm">
                    <p>&copy; <?php echo date('Y'); ?> UniStay. All rights reserved.</p>
                </div>
            </div>
        </footer>
        
        <script src="/js/main.js"></script>
    </body>
    </html>
    <?php
}

function startPage($title = 'UniStay') {
    renderHeader($title);
}

function endPage() {
    renderFooter();
}
