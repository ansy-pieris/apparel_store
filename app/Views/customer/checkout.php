<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar_customer.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$cart = $_SESSION['cart'] ?? [];
$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['total'];
}

// Show thank you modal if session flag is set
if (isset($_SESSION['order_success'])) {
  unset($_SESSION['cart']); // Clear cart
  echo "<script>
    alert('Thank you for your purchase! Your order will be delivered between today and ' + new Date(Date.now() + 4 * 24 * 60 * 60 * 1000).toLocaleDateString());
    window.location.href = '/apparel_store/public/home';
  </script>";
  unset($_SESSION['order_success']);
}
?>

<div class="pt-24 pb-12 min-h-screen bg-black text-white">
  <div class="max-w-6xl mx-auto px-4">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <form action="/apparel_store/public/submit-order" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Shipping Form -->
      <div class="space-y-4 bg-white bg-opacity-10 backdrop-blur-md p-6 rounded-lg">
        <h2 class="text-xl font-semibold mb-4">Shipping Details</h2>

        <div>
          <label class="block mb-1 font-semibold">Recipient Name*</label>
          <input type="text" name="recipient_name" required class="w-full p-2 bg-gray-800 text-white rounded" placeholder="John Doe">
        </div>

        <div>
          <label class="block mb-1 font-semibold">Phone Number*</label>
          <input type="text" name="phone" required class="w-full p-2 bg-gray-800 text-white rounded" placeholder="+94XXXXXXXXX">
        </div>

        <div>
          <label class="block mb-1 font-semibold">Street Address*</label>
          <input type="text" name="address" required class="w-full p-2 bg-gray-800 text-white rounded" placeholder="123 Main Street">
        </div>

        <div>
          <label class="block mb-1 font-semibold">City*</label>
          <input type="text" name="city" required class="w-full p-2 bg-gray-800 text-white rounded" placeholder="Colombo">
        </div>

        <div>
          <label class="block mb-1 font-semibold">Postal Code*</label>
          <input type="text" name="postal_code" required class="w-full p-2 bg-gray-800 text-white rounded" placeholder="00000">
        </div>
      </div>

      <!-- Order Summary -->
      <div class="bg-white bg-opacity-10 backdrop-blur-md p-6 rounded-lg">
        <h2 class="text-xl font-semibold mb-4">Your Order</h2>
        <table class="w-full text-left mb-6">
          <thead>
            <tr class="text-gray-300">
              <th class="pb-2">Product</th>
              <th class="pb-2">Quantity</th>
              <th class="pb-2">Price</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $item): ?>
              <tr class="border-b border-gray-700">
                <td class="py-2 flex items-center space-x-3">
                  <img src="/apparel_store/public/uploads/<?= htmlspecialchars($item['image']) ?>" class="w-12 h-12 object-cover rounded" alt="<?= htmlspecialchars($item['name']) ?>">
                  <span><?= htmlspecialchars($item['name']) ?></span>
                </td>
                <td class="py-2">x<?= $item['quantity'] ?></td>
                <td class="py-2">Rs. <?= number_format($item['price'], 2) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="border-t border-gray-600 pt-4 text-sm space-y-1">
          <div class="flex justify-between">
            <span>Subtotal:</span>
            <span>Rs. <?= number_format($subtotal, 2) ?></span>
          </div>
          <div class="flex justify-between">
            <span>Shipping:</span>
            <span>Free</span>
          </div>
          <div class="flex justify-between font-semibold">
            <span>Total:</span>
            <span>Rs. <?= number_format($subtotal, 2) ?></span>
          </div>
        </div>

        <!-- Payment Method -->
        <div class="mt-6 space-y-2">
          <label class="block font-semibold mb-1">Payment Method</label>
          <label class="flex items-center space-x-2">
            <input type="radio" name="payment_method" value="cod" class="accent-white" checked>
            <span>Cash on Delivery</span>
          </label>
          <label class="flex items-center space-x-2">
            <input type="radio" name="payment_method" value="card" class="accent-white">
            <span>Card Payment</span>
          </label>

          <!-- Card Details Section -->
          <div id="card-details" class="hidden space-y-2 mt-4">
            <label class="block font-semibold">Card Type</label>
            <div class="flex items-center space-x-4">
              <label class="flex items-center space-x-2">
                <input type="radio" name="card_type" value="visa" class="accent-white">
                <span>Visa</span>
              </label>
              <label class="flex items-center space-x-2">
                <input type="radio" name="card_type" value="mastercard" class="accent-white">
                <span>MasterCard</span>
              </label>
            </div>

            <div>
              <label class="block font-semibold">Card Number</label>
              <input type="text" name="card_number" class="w-full p-2 bg-gray-800 text-white rounded" placeholder="1234 5678 9012 3456">
            </div>

            <div>
              <label class="block font-semibold">Name on Card</label>
              <input type="text" name="card_name" class="w-full p-2 bg-gray-800 text-white rounded" placeholder="John Doe">
            </div>

            <div>
              <label class="block font-semibold">CVV</label>
              <input type="text" name="card_cvv" class="w-full p-2 bg-gray-800 text-white rounded" placeholder="123">
            </div>
          </div>
        </div>

        <button type="submit" class="mt-6 w-full bg-red-600 text-black py-2 rounded text-lg font-semibold hover:bg-whites transition">Place Order</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const cardDetails = document.getElementById('card-details');
    const radios = document.querySelectorAll('input[name="payment_method"]');

    radios.forEach(radio => {
      radio.addEventListener('change', function () {
        cardDetails.classList.toggle('hidden', this.value !== 'card');
      });
    });
  });
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
