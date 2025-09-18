<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar_customer.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$cart = $_SESSION['cart'] ?? [];
$subtotal = 0;

require_once __DIR__ . '/../../../core/Database.php';

$db = (new \Core\Database())->getConnection();

// Show thank you message after order
if (isset($_SESSION['order_success'])) {
  unset($_SESSION['cart']);
  echo "<script>
    alert('Thank you for your purchase! Your order will be delivered between today and ' + new Date(Date.now() + 4 * 24 * 60 * 60 * 1000).toLocaleDateString());
    window.location.href = '/apparel_store/public/home';
  </script>";
  unset($_SESSION['order_success']);
}

?>

<div class="pt-24 pb-12 min-h-screen bg-black text-white">
  <div class="max-w-6xl mx-auto px-4">
    <h1 class="text-3xl font-bold mb-6">Your Cart</h1>

    <?php if (empty($cart)): ?>
      <p class="text-center text-gray-400">Your cart is empty.</p>
    <?php else: ?>
      <div class="bg-white bg-opacity-10 backdrop-blur-md p-6 rounded-lg overflow-x-auto">
        <table class="w-full text-left">
          <thead>
            <tr class="border-b border-gray-600">
              <th class="py-2">Image</th>
              <th class="py-2">Product</th>
              <th class="py-2">Price</th>
              <th class="py-2">Quantity</th>
              <th class="py-2">Total</th>
              <th class="py-2">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $item): 
              $subtotal += $item['total'];

              // 🔍 Get current stock from DB
              $stockCheck = $db->prepare("SELECT stock FROM products WHERE product_id = ?");
              $stockCheck->execute([$item['product_id']]);
              $stockAvailable = $stockCheck->fetchColumn();
            ?>
              <tr class="border-b <?= ($stockAvailable < $item['quantity']) ? 'bg-red-900 bg-opacity-20' : 'border-gray-700' ?>">
                <td class="py-4">
                  <img src="/apparel_store/public/uploads/<?= htmlspecialchars($item['image']) ?>" 
                       alt="<?= htmlspecialchars($item['name']) ?>" 
                       class="w-18 h-20 object-contain rounded">
                </td>
                <td class="py-4">
                  <?= htmlspecialchars($item['name']) ?>
                  <?php if ($stockAvailable < $item['quantity']): ?>
                    <p class="text-sm text-yellow-400">Only <?= $stockAvailable ?> available</p>
                  <?php endif; ?>
                </td>
                <td class="py-4">Rs. <?= number_format($item['price'], 2) ?></td>
                <td class="py-4">
                  <form action="/apparel_store/public/update-cart" method="POST" class="flex items-center gap-2">
                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1"
                           class="bg-gray-800 text-white w-16 text-center rounded">
                    <button type="submit" class="text-blue-400 text-sm hover:underline">Update</button>
                  </form>
                </td>
                <td class="py-4">Rs. <?= number_format($item['total'], 2) ?></td>
                <td class="py-4">
                  <form action="/apparel_store/public/remove-from-cart" method="POST" onsubmit="return confirm('Remove this item?');">
                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                    <button type="submit" class="text-red-500 hover:underline">Remove</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="mt-6 text-right">
          <h2 class="text-xl font-semibold">Subtotal: Rs. <?= number_format($subtotal, 2) ?></h2>
          <a href="/apparel_store/public/checkout"
             class="inline-block mt-4 bg-white text-black px-6 py-2 rounded hover:bg-gray-200">
            Proceed to Checkout
          </a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
