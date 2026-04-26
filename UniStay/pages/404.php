<?php
require_once __DIR__ . '/../includes/layout.php';

startPage('Page Not Found - UniStay');
?>

<div class="container py-20 text-center">
    <div class="max-w-md mx-auto card p-12">
        <div class="text-6xl mb-4">404</div>
        <h1 class="text-3xl font-bold mb-4">Page Not Found</h1>
        <p class="text-gray-600 mb-8">The page you're looking for doesn't exist or has been moved.</p>
        <a href="/" class="btn btn-primary">Go Home</a>
    </div>
</div>

<?php endPage(); ?>
