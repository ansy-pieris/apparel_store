<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!-- Customer Navbar -->
<nav class="bg-black shadow-md fixed w-full top-0 left-0 z-50 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16 items-center">
      <!-- Logo -->
      <div class="flex-shrink-0">
       <a href="/apparel_store/public/home" class="flex items-center space-x-2 text-xl font-bold text-white hover:text-gray-300">
  <img src="/apparel_store/public/images/logo.png" alt="ARES Logo" class="h-17 w-16 object-contain">
  <span>ARES</span>
</a>

      </div>

      <!-- Links (Desktop) -->
      <div class="hidden md:flex space-x-8 items-center">
        <a href="/apparel_store/public/home" class="hover:text-gray-300">Home</a>
        <a href="/apparel_store/public/about" class="hover:text-gray-300">About</a>
        <a href="/apparel_store/public/faq" class="hover:text-gray-300">FAQ</a>

        <!-- Store Dropdown -->
        <div class="relative" id="desktop-store-dropdown">
          <button id="desktop-store-toggle" class="hover:text-gray-300 focus:outline-none flex items-center">
            Store ▾
          </button>
          <div id="desktop-store-menu" class="absolute hidden bg-black mt-2 rounded shadow-lg z-50">
            <a href="/apparel_store/public/mens" class="block px-4 py-2 text-sm hover:bg-gray-800">Men</a>
            <a href="/apparel_store/public/womens" class="block px-4 py-2 text-sm hover:bg-gray-800">Women</a>
            <a href="/apparel_store/public/accessories" class="block px-4 py-2 text-sm hover:bg-gray-800">Accessories</a>
            <a href="/apparel_store/public/footwear" class="block px-4 py-2 text-sm hover:bg-gray-800">Footwear</a>
          </div>
        </div>

        <a href="/apparel_store/public/contact" class="hover:text-gray-300">Contact</a>
        <a href="/apparel_store/public/track-orders" class="hover:text-gray-300">Track My Order</a>
      </div>

      <!-- Auth Buttons + Icons (Desktop) -->
      <div class="hidden md:flex space-x-4 items-center">
        <?php if ($isLoggedIn): ?>
          <a href="/apparel_store/public/logout" class="hover:underline text-sm">Logout</a>
        <?php else: ?>
          <a href="/apparel_store/public/login" class="hover:underline text-sm">Login</a>
          <a href="/apparel_store/public/register" class="bg-white text-black px-4 py-2 rounded hover:bg-gray-200 text-sm">Register</a>
        <?php endif; ?>

        <!-- Icons -->
        <a href="/apparel_store/public/cart" class="text-white hover:text-gray-300 text-xl" aria-label="Cart">
          <i class="fas fa-shopping-cart"></i>
        </a>
        <a href="/apparel_store/public/profile" class="text-white hover:text-gray-300 text-xl" aria-label="Profile">
          <i class="fas fa-user-circle"></i>
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <div class="md:hidden">
        <button id="mobile-menu-btn" class="focus:outline-none text-white">☰</button>
      </div>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="md:hidden hidden px-4 pb-4 space-y-2">
    <a href="/apparel_store/public/home" class="block py-2 hover:text-gray-300">Home</a>
    <a href="/apparel_store/public/about" class="block py-2 hover:text-gray-300">About</a>
    <a href="/apparel_store/public/faq" class="block py-2 hover:text-gray-300">FAQ</a>

    <!-- Collapsible Store Dropdown in Mobile -->
    <button id="mobile-store-toggle" class="w-full text-left py-2 hover:text-gray-300 focus:outline-none">Store ▾</button>
    <div id="mobile-store-menu" class="hidden pl-4">
      <a href="/apparel_store/public/mens" class="block py-1 text-sm hover:text-gray-300">Men</a>
      <a href="/apparel_store/public/womens" class="block py-1 text-sm hover:text-gray-300">Women</a>
      <a href="/apparel_store/public/accessories" class="block py-1 text-sm hover:text-gray-300">Accessories</a>
      <a href="/apparel_store/public/footwear" class="block py-1 text-sm hover:text-gray-300">Footwear</a>
    </div>

    <a href="/apparel_store/public/contact" class="block py-2 hover:text-gray-300">Contact</a>
    <a href="/apparel_store/public/track-orders" class="hover:text-gray-300">Track My Order</a>
    
    <?php if ($isLoggedIn): ?>
      <a href="/apparel_store/public/logout" class="block py-2 text-sm text-white hover:text-gray-300">Logout</a>
    <?php else: ?>
      <a href="/apparel_store/public/login" class="block py-2 text-sm text-white hover:text-gray-300">Login</a>
      <a href="/apparel_store/public/register" class="block bg-white text-black py-2 px-4 rounded text-center text-sm hover:bg-gray-200">Register</a>
    <?php endif; ?>

    <!-- Icons -->
    <div class="flex space-x-4 pt-2">
      <a href="/apparel_store/public/cart" class="text-white hover:text-gray-300 text-xl" aria-label="Cart">
        <i class="fas fa-shopping-cart"></i>
      </a>
      <a href="/apparel_store/public/profile" class="text-white hover:text-gray-300 text-xl" aria-label="Profile">
        <i class="fas fa-user-circle"></i>
      </a>
    </div>
  </div>
</nav>

<!-- Script -->
<script>
  const mobileBtn = document.getElementById('mobile-menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  const mobileStoreToggle = document.getElementById('mobile-store-toggle');
  const mobileStoreMenu = document.getElementById('mobile-store-menu');

  const desktopToggle = document.getElementById('desktop-store-toggle');
  const desktopMenu = document.getElementById('desktop-store-menu');
  const desktopDropdown = document.getElementById('desktop-store-dropdown');

  // Mobile menu toggle
  mobileBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });

  // Mobile store submenu toggle
  mobileStoreToggle.addEventListener('click', () => {
    mobileStoreMenu.classList.toggle('hidden');
  });

  // Desktop store dropdown toggle
  desktopToggle.addEventListener('click', (e) => {
    e.preventDefault();
    desktopMenu.classList.toggle('hidden');
  });

  // Close desktop dropdown when clicking outside
  document.addEventListener('click', (e) => {
    if (!desktopDropdown.contains(e.target)) {
      desktopMenu.classList.add('hidden');
    }
  });
</script>
