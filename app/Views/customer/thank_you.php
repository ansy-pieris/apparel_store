<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/navbar_customer.php'; ?>
<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<div class="min-h-screen flex items-center justify-center bg-black text-white pt-24 px-4">
    <div class="bg-white bg-opacity-10 backdrop-blur-md p-8 rounded-lg text-center max-w-lg w-full">
        <h1 class="text-3xl font-bold mb-4">Thank You!</h1>
        <p class="text-lg text-gray-200 mb-6">
            <?= htmlspecialchars($_SESSION['thank_you_message'] ?? 'Your order has been placed.') ?>
        </p>
        <a href="/apparel_store/public/home" class="inline-block bg-white text-black font-semibold px-6 py-3 rounded hover:bg-gray-300 transition">Back to Home</a>
    </div>
</div>

<?php unset($_SESSION['thank_you_message']); ?>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
