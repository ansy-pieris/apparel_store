<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar_customer.php';
?>

<!-- Hero Section -->
<div class="relative w-full h-[60vh] bg-black text-white mt-16">
    <img src="/apparel_store/public/images/Ares.jpg" alt="Men's Wardrobe" class="w-full h-full object-contain opacity-30">
    <div class="absolute inset-0 flex items-center justify-center">
        <h1 class="text-5xl font-bold tracking-wide">MEN'S WARDROBE</h1>
    </div>
</div>

<!-- Product Grid -->
<div class="bg-black text-white py-16 px-6 lg:px-20">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-12">

        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="bg-neutral-900 group rounded-2xl overflow-hidden shadow-xl 
                            transition-all duration-700 ease-in-out hover:bg-white hover:scale-105">
                    
                    <div class="w-full h-80 overflow-hidden">
                        <img src="/apparel_store/public/uploads/<?= htmlspecialchars($product['image']) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>" 
                             class="w-full h-full object-contain transition-all duration-700 ease-in-out">
                    </div>

                    <div class="p-6 space-y-3 transition-all duration-700 ease-in-out">
                        <h2 class="text-2xl font-bold text-white group-hover:text-black transition-all duration-700 ease-in-out">
                            <?= htmlspecialchars($product['name']) ?>
                        </h2>
                        <p class="text-lg text-gray-300 group-hover:text-black transition-all duration-700 ease-in-out">
                            Rs. <?= number_format($product['price'], 2) ?>
                        </p>
                        <a href="/apparel_store/public/product_details?product_id=<?= $product['product_id'] ?>" 
                           class="text-white group-hover:text-black underline text-base transition-all duration-700 ease-in-out">
                           View Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="col-span-full text-center text-gray-400">No products available in this category.</p>
        <?php endif; ?>

    </div>
</div>



<?php
require_once __DIR__ . '/../partials/footer.php';
?>
