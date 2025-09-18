<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar_customer.php'; ?>

<body class="bg-gray-100 min-h-screen">

<main class="max-w-7xl mx-auto p-6">
  <h1 class="text-3xl font-semibold mb-6">Manage Orders</h1>

  <!-- Orders Table -->
  <section class="bg-white p-6 rounded shadow">
    <table class="min-w-full border-collapse border border-gray-300">
      <thead>
        <tr>
          <th class="border border-gray-300 px-4 py-2 text-center">Order ID</th>
          <th class="border border-gray-300 px-4 py-2 text-center">Customer Name</th>
          <th class="border border-gray-300 px-4 py-2 text-center">Order Date</th>
          <th class="border border-gray-300 px-4 py-2 text-center">Status</th>
        </tr>
      </thead>
      <tbody id="orders-tbody">
        <?php if (!empty($orders)): ?>
          <?php foreach ($orders as $order): ?>
            <?php
              $statusClass = match($order['status']) {
                'pending' => 'text-yellow-600',
                'processing' => 'text-blue-600',
                'shipped' => 'text-indigo-600',
                'delivered' => 'text-green-600',
                'cancelled' => 'text-red-600',
                default => 'text-gray-600',
              };
            ?>
            <tr data-order-id="<?= htmlspecialchars($order['order_id']) ?>">
              <td class="border border-gray-300 px-4 py-2 text-center"><?= htmlspecialchars($order['order_id']) ?></td>
              <td class="border border-gray-300 px-4 py-2 text-center"><?= htmlspecialchars($order['user_name']) ?></td>
              <td class="border border-gray-300 px-4 py-2 text-center"><?= htmlspecialchars(date('Y-m-d', strtotime($order['created_at']))) ?></td>
              <td class="border border-gray-300 px-4 py-2 font-semibold <?= $statusClass ?> status-cell">
                <?= ucfirst(htmlspecialchars($order['status'])) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center p-4">No orders found.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>
</main>

</body>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
