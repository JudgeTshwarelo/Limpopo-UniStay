<?php
require_once __DIR__ . '/../includes/layout.php';

startPage('Home - UniStay');
?>

<section class="bg-gradient-to-br from-blue-50 via-white to-blue-50 py-20">
    <div class="container">
        <div class="max-w-3xl mx-auto text-center mb-12">
            <div class="inline-block mb-4">
                <span class="badge badge-primary">✓ Trusted by 500+ students</span>
            </div>
            <h1 class="text-5xl font-bold mb-6 text-gray-900">Find Your Perfect<br><span class="text-blue-600">Student Home</span></h1>
            <p class="text-xl text-gray-600 mb-8">
                Stop scrolling through WhatsApp groups. Browse verified accommodation near your campus — no scams, no agency fees.
            </p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="/browse" class="btn btn-primary btn-lg">🔍 Browse Listings</a>
                <a href="/browse?map=true" class="btn btn-outline btn-lg">📍 Map View</a>
            </div>
        </div>
        
        <div class="grid grid-3 gap-4 max-w-2xl mx-auto">
            <div class="text-center">
                <div class="text-4xl mb-2">🏠</div>
                <p class="font-semibold text-lg">200+ Listings</p>
                <p class="text-sm text-gray-600">Verified</p>
            </div>
            <div class="text-center">
                <div class="text-4xl mb-2">👥</div>
                <p class="font-semibold text-lg">500+ Students</p>
                <p class="text-sm text-gray-600">Happy Users</p>
            </div>
            <div class="text-center">
                <div class="text-4xl mb-2">🎓</div>
                <p class="font-semibold text-lg">3 Universities</p>
                <p class="text-sm text-gray-600">Covered</p>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="container">
        <h2 class="text-4xl font-bold text-center mb-12">Why Choose UniStay?</h2>
        
        <div class="grid grid-2 gap-8">
            <div class="card">
                <div class="text-4xl mb-4">✓</div>
                <h3 class="text-xl font-bold mb-2">Verified Listings</h3>
                <p class="text-gray-600">Every property is reviewed by our team. Look for the green badge.</p>
            </div>
            <div class="card">
                <div class="text-4xl mb-4">📍</div>
                <h3 class="text-xl font-bold mb-2">Near Campus</h3>
                <p class="text-gray-600">Find accommodation within walking distance of your university.</p>
            </div>
            <div class="card">
                <div class="text-4xl mb-4">💬</div>
                <h3 class="text-xl font-bold mb-2">Direct Messaging</h3>
                <p class="text-gray-600">Contact landlords directly. No middlemen, no agency fees.</p>
            </div>
            <div class="card">
                <div class="text-4xl mb-4">⭐</div>
                <h3 class="text-xl font-bold mb-2">Reviews & Ratings</h3>
                <p class="text-gray-600">Read honest reviews from fellow students before you decide.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-gray-50">
    <div class="container">
        <h2 class="text-4xl font-bold text-center mb-12">Browse by University</h2>
        
        <div class="grid grid-3 gap-6">
            <?php
            $universities = [
                [
                    'name' => 'University of Limpopo',
                    'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?w=600&q=80'
                ],
                [
                    'name' => 'University of Venda',
                    'image' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=600&q=80'
                ],
                [
                    'name' => 'University of Johannesburg',
                    'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&q=80'
                ]
            ];
            
            foreach ($universities as $uni) {
                $name = htmlspecialchars($uni['name']);
                $image = htmlspecialchars($uni['image']);
                $slug = urlencode($uni['name']);
                ?>
                <a href="/browse?university=<?php echo $slug; ?>" class="group cursor-pointer">
                    <div class="rounded-lg overflow-hidden aspect-video bg-gray-300 mb-4">
                        <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                    </div>
                    <h3 class="font-bold text-lg group-hover:text-blue-600"><?php echo $name; ?></h3>
                </a>
                <?php
            }
            ?>
        </div>
    </div>
</section>

<section class="py-20 bg-blue-600 text-white">
    <div class="container text-center">
        <h2 class="text-4xl font-bold mb-6">Ready to Find Your Home?</h2>
        <p class="text-xl mb-8 text-blue-100">Join hundreds of students already using UniStay</p>
        <a href="/browse" class="btn bg-white text-blue-600 font-bold px-8 py-3 rounded-lg hover:bg-gray-100">Start Browsing Now</a>
    </div>
</section>

<?php endPage(); ?>
