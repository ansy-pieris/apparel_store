<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar_admin.php'; ?>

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
          <th class="border border-gray-300 px-4 py-2 text-center">Update Status</th>
          <!-- <th class="border border-gray-300 px-4 py-2 text-center">Actions</th> -->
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
              <td class="border border-gray-300 px-4 py-2 text-center">
                <select class="status-dropdown border border-gray-300 rounded px-2 py-1" data-order-id="<?= htmlspecialchars($order['order_id']) ?>">
                  <option value="">Select Status</option>
                  <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                  <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                  <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                  <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                  <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
              </td>
              <!-- <td class="border border-gray-300 px-4 py-2 text-center">
                <button type="button" class="view-details-btn bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700" data-order-id="<?= htmlspecialchars($order['order_id']) ?>">
                  View Details
                </button>
              </td> -->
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

<!-- Order Details Modal -->
<!-- <div id="order-details-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    <div class="flex justify-between items-center p-6 border-b border-gray-200">
      <h2 class="text-2xl font-semibold text-gray-800">Order Details</h2>
      <button id="close-modal" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
    </div>

    <div class="p-6">
      <div class="mb-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-700">Order Information</h3>
        <div class="bg-gray-50 p-4 rounded-lg grid grid-cols-1 md:grid-cols-2 gap-4">
          <div><strong>Order ID:</strong> <div id="modal-order-id" class="text-gray-800 font-semibold">-</div></div>
          <div><strong>Order Date:</strong> <div id="modal-order-date" class="text-gray-800">-</div></div>
          <div><strong>Status:</strong> <div id="modal-current-status" class="text-sm font-semibold text-gray-800">-</div></div>
          <div><strong>Total Amount:</strong> <div id="modal-total-amount" class="text-gray-800 font-semibold">-</div></div>
        </div>
      </div>

      <div class="mb-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-700">Customer Information</h3>
        <div class="bg-gray-50 p-4 rounded-lg grid grid-cols-1 md:grid-cols-2 gap-4">
          <div><strong>Name:</strong> <div id="modal-customer-name">-</div></div>
          <div><strong>Email:</strong> <div id="modal-customer-email">-</div></div>
          <div><strong>Phone:</strong> <div id="modal-customer-phone">-</div></div>
          <div><strong>Address:</strong> <div id="modal-customer-address">-</div></div>
        </div>
      </div>

      <div class="mb-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-700">Order Items</h3>
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
          <table class="min-w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-sm font-medium text-gray-600">Product</th>
                <th class="px-4 py-3 text-center text-sm font-medium text-gray-600">Quantity</th>
                <th class="px-4 py-3 text-right text-sm font-medium text-gray-600">Price</th>
                <th class="px-4 py-3 text-right text-sm font-medium text-gray-600">Total</th>
              </tr>
            </thead>
            <tbody id="modal-order-items" class="divide-y divide-gray-200"></tbody>
          </table>
        </div>
      </div>

      <div class="bg-gray-50 p-4 rounded-lg">
        <h3 class="text-lg font-semibold mb-4 text-gray-700">Order Summary</h3>
        <div class="space-y-2">
          <div class="flex justify-between text-gray-600"><span>Subtotal:</span> <span id="order-subtotal">-</span></div>
          <div class="flex justify-between text-gray-600"><span>Shipping:</span> <span id="order-shipping">Rs. 500.00</span></div>
          <div class="flex justify-between text-gray-600"><span>Tax:</span> <span id="order-tax">Rs. 0.00</span></div>
          <hr class="my-2">
          <div class="flex justify-between text-lg font-semibold text-gray-800"><span>Total:</span> <span id="order-total">-</span></div>
        </div>
      </div>
    </div>

    <div class="flex justify-end p-6 border-t border-gray-200 bg-gray-50">
      <button id="close-modal-footer" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">Close</button>
    </div>
  </div>
</div> -->

<script>
console.log("Manage Orders JS loaded");

document.addEventListener('DOMContentLoaded', function () {
  // const modal = document.getElementById('order-details-modal');
  // const closeModalBtns = document.querySelectorAll('#close-modal, #close-modal-footer');

  // View Details via delegation (DISABLED)
  // document.addEventListener('click', function (e) {
  //   if (e.target.classList.contains('view-details-btn')) {
  //     const orderId = e.target.getAttribute('data-order-id');
  //     console.log('Clicked View Details for:', orderId);
  //     openOrderModal(orderId);
  //   }
  // });

  // Close modal (DISABLED)
  // closeModalBtns.forEach(btn => {
  //   btn.addEventListener('click', () => modal.classList.add('hidden'));
  // });
  // modal.addEventListener('click', function (e) {
  //   if (e.target === modal) modal.classList.add('hidden');
  // });

  // Update status
  document.addEventListener('change', function (e) {
    if (e.target.classList.contains('status-dropdown')) {
      const orderId = e.target.getAttribute('data-order-id');
      const newStatus = e.target.value;
      if (newStatus && confirm('Are you sure you want to update the status?')) {
        updateOrderStatus(orderId, newStatus);
      }
    }
  });

  // openOrderModal and populateModalData (DISABLED)
  // function openOrderModal(orderId) {
  //   fetch(`/apparel_store/public/get-order-details?order_id=${orderId}`)
  //     .then(res => res.json())
  //     .then(data => {
  //       populateModalData(data.order, data.items);
  //       modal.classList.remove('hidden');
  //     })
  //     .catch(err => {
  //       console.error('Failed to fetch order details', err);
  //       alert('Error fetching order details');
  //     });
  // }

  // function populateModalData(order, items) {
  //   document.getElementById('modal-order-id').textContent = order.order_id;
  //   document.getElementById('modal-order-date').textContent = new Date(order.created_at).toLocaleDateString();
  //   document.getElementById('modal-current-status').textContent = order.status;
  //   document.getElementById('modal-total-amount').textContent = `Rs. ${order.total_amount.toFixed(2)}`;
  //   document.getElementById('modal-customer-name').textContent = order.customer_name;
  //   document.getElementById('modal-customer-email').textContent = order.email;
  //   document.getElementById('modal-customer-phone').textContent = order.phone;
  //   document.getElementById('modal-customer-address').textContent = `${order.address}, ${order.city}, ${order.postal_code}`;

  //   let subtotal = 0;
  //   const tbody = document.getElementById('modal-order-items');
  //   tbody.innerHTML = '';

  //   items.forEach(item => {
  //     const total = item.quantity * item.price;
  //     subtotal += total;
  //     const row = document.createElement('tr');
  //     row.innerHTML = `
  //       <td class="px-4 py-2">${item.name}</td>
  //       <td class="text-center">${item.quantity}</td>
  //       <td class="text-right">Rs. ${item.price.toFixed(2)}</td>
  //       <td class="text-right">Rs. ${total.toFixed(2)}</td>`;
  //     tbody.appendChild(row);
  //   });

  //   document.getElementById('order-subtotal').textContent = `Rs. ${subtotal.toFixed(2)}`;
  //   document.getElementById('order-total').textContent = `Rs. ${(subtotal + 500).toFixed(2)}`;
  // }

  function updateOrderStatus(orderId, newStatus) {
    fetch('/apparel_store/public/update-order-status', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ order_id: orderId, status: newStatus })
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const row = document.querySelector(`tr[data-order-id="${orderId}"]`);
          const statusCell = row.querySelector('.status-cell');
          statusCell.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
          statusCell.className = 'border border-gray-300 px-4 py-2 font-semibold status-cell ' + getStatusClass(newStatus);
          alert('Order status updated successfully!');
        } else {
          alert('Failed to update order status.');
        }
      });
  }

  function getStatusClass(status) {
    const classes = {
      'pending': 'text-yellow-600',
      'processing': 'text-blue-600',
      'shipped': 'text-indigo-600',
      'delivered': 'text-green-600',
      'cancelled': 'text-red-600'
    };
    return classes[status] || 'text-gray-600';
  }
});
</script>


</body>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
