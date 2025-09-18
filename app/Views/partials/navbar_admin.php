<!-- Staff Navbar -->
<nav class="bg-black shadow-md fixed w-full top-0 left-0 z-50 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16 items-center">
      <!-- Logo -->
      <div class="flex-shrink-0">
<a href="/apparel_store/public/home" class="flex items-center space-x-2 text-xl font-bold text-white hover:text-gray-300">
  <img src="/apparel_store/public/images/logo.png" alt="ARES Logo" class="h-17 w-16 object-contain">
  <span>ARES</span>
</a>      </div>

      <!-- Links (Desktop) -->
      <div class="hidden md:flex space-x-8 items-center">
        <a href="/apparel_store/public/a-dashboard" class="hover:text-gray-300">Dashboard</a>
        <a href="/apparel_store/public/manage-staff" class="hover:text-gray-300">Manage Staff</a>
        <a href="/apparel_store/public/a-products" class="hover:text-gray-300">Manage Products</a>
        <a href="/apparel_store/public/a-orders" class="hover:text-gray-300">Manage Orders</a>
        <!-- <a href="/apparel_store/public/a-profile" class="hover:text-gray-300">Profile</a> -->
        <a href="/apparel_store/public/logout" class="hover:text-gray-300">Logout</a>
      </div>

      <!-- Icons (Desktop) -->
      <div class="hidden md:flex items-center space-x-4 ">
        <a href="/apparel_store/public/a-profile" class="text-white hover:text-gray-300 text-xl" aria-label="Profile">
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
    <a href="/apparel_store/public/a-dashboard" class="block py-2 hover:text-gray-300">Dashboard</a>
    <a href="/apparel_store/public/a-dashboard" class="hover:text-gray-300">Manage Staff</a>
    <a href="/apparel_store/public/a-products" class="block py-2 hover:text-gray-300">Manage Products</a>
    <a href="/apparel_store/public/a-orders" class="block py-2 hover:text-gray-300">Manage Orders</a>
    <!-- <a href="/apparel_store/public/a-profile" class="block py-2 hover:text-gray-300">Profile</a> -->
    <a href="/apparel_store/public/logout" class="block py-2 hover:text-gray-300">Logout</a>

    <!-- Profile Icon -->
    <div class="flex space-x-4 pt-2">
      <a href="/apparel_store/public/a-profile" class="text-white hover:text-gray-300 text-xl" aria-label="Profile">
        <i class="fas fa-user-circle"></i>
      </a>
    </div>
  </div>
</nav>

<!-- Script -->
<script>
  const mobileBtn = document.getElementById('mobile-menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');

  // Mobile menu toggle
  mobileBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });
</script>
