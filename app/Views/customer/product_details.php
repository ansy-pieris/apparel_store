<?php
require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/navbar_customer.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// require_once __DIR__ . '/../../core/Database.php';
use Core\Database;

$db = (new Database())->getConnection();
$cart = $_SESSION['cart'] ?? [];

$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['total'];
}

// Show success message after Add to Cart
if (isset($_SESSION['success'])) {
  echo "<script>
    alert('Product successfully added to cart!');
  </script>";
  unset($_SESSION['success']);
}
?>

<div class="min-h-screen bg-black text-white pt-24 px-6 lg:px-20 pb-16">
    <div class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center gap-10">

        <!-- Product Image -->
        <div class="w-full lg:w-1/2">
            <img src="/apparel_store/public/uploads/<?= htmlspecialchars($product['image']) ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>" 
                 class="w-full h-auto rounded-xl shadow-lg object-contain">
        </div>

        <!-- Product Details + Add to Cart Form -->
        <div class="w-full lg:w-1/2 space-y-6">

            <!-- Error Message -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="text-red-500 font-medium mb-4"><?= htmlspecialchars($_SESSION['error']) ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Product Details -->
            <h1 class="text-4xl font-bold"><?= htmlspecialchars($product['name']) ?></h1>
            <p class="text-2xl font-semibold text-blue-300">Rs. <?= number_format($product['price'], 2) ?></p>
            <p class="text-gray-300"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

            <!-- Stock Info -->
            <?php if ($product['stock'] <= 0): ?>
                <p class="text-sm text-red-500 font-semibold">Out of stock</p>
            <?php elseif ($product['stock'] < 10): ?>
                <p class="text-sm text-yellow-400">Only <?= $product['stock'] ?> left in stock</p>
            <?php else: ?>
                <p class="text-sm text-green-400">In Stock</p>
            <?php endif; ?>

            <p class="text-sm text-gray-400">Category: <?= $product['category_name'] ?? 'Uncategorized' ?></p>

            <!-- Form only if stock is available -->
            <?php if ($product['stock'] > 0): ?>
                <form action="/apparel_store/public/add-to-cart" method="POST" class="space-y-4 mt-4">
                    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                    <input type="hidden" name="price" value="<?= $product['price'] ?>">
                    <input type="hidden" name="image" value="<?= $product['image'] ?>">
                    <input type="hidden" name="name" value="<?= $product['name'] ?>">

                    <!-- Quantity Selection -->
                    <div>
                        <label for="quantity" class="block mb-2 font-semibold">Quantity</label>
                        <input type="number" id="quantity" name="quantity" min="1" max="<?= $product['stock'] ?>" value="1"
                               class="w-24 bg-black border border-white text-white px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-white">
                    </div>

                    <!-- Add to Cart Button -->
                    <button type="submit"
                            class="bg-white text-black font-bold px-6 py-3 rounded hover:bg-gray-300 transition">
                        Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <div class="mt-6">
                    <button disabled
                            class="bg-gray-600 text-white font-bold px-6 py-3 rounded cursor-not-allowed opacity-50">
                        Out of Stock
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
