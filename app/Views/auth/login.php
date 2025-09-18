<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar_customer.php'; ?>

<div class="min-h-screen bg-black flex items-center justify-center pt-20">

  <div class="bg-blue-400 bg-opacity-5 backdrop-blur-md text-white rounded-xl shadow-lg w-full max-w-md p-8 border border-blue-400">
    <h2 class="text-3xl font-semibold mb-6 text-center">Login to ARES</h2>

    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_SESSION['error'])) {
        echo '<p class="text-red-500 text-center mb-6">' . htmlspecialchars($_SESSION['error']) . '</p>';
        unset($_SESSION['error']);
    }
    ?>

    <form action="/apparel_store/public/handle-login" method="POST" class="space-y-4">
      <div>
        <label for="email" class="block text-sm font-medium">Email</label>
        <input type="email" name="email" id="email" required
               class="w-full px-4 py-2 bg-white bg-opacity-20 text-white placeholder-gray-200 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400" />
      </div>

      <div>
        <label for="password" class="block text-sm font-medium">Password</label>
        <input type="password" name="password" id="password" required
               class="w-full px-4 py-2 bg-white bg-opacity-20 text-white placeholder-gray-200 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400" />
      </div>

      <button type="submit" class="w-full bg-blue-400 bg-opacity-20 text-white py-2 rounded-md hover:bg-opacity-40 transition border border-white">
        Login
      </button>
    </form>

    <p class="mt-4 text-sm text-center">
      Don't have an account?
      <a href="/apparel_store/public/register" class="underline hover:text-blue-300">Register</a>
    </p>
  </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
