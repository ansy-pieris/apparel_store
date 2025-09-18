<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<?php
session_start();
// Simulate setting success message like your controllers do
if (isset($_POST['test_success'])) {
    $_SESSION['success'] = "Password updated successfully! 🎉";
}
if (isset($_POST['test_error'])) {
    $_SESSION['error'] = "Something went wrong. Please try again.";
}
?>

<?php require_once __DIR__ . '/app/Views/partials/notifications.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-center mb-8">Notification System Test</h1>
        
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-xl font-semibold mb-4">Test the Notification System</h2>
            <p class="text-gray-600 mb-6">Click the buttons below to test different types of notifications:</p>
            
            <div class="space-y-4">
                <form method="POST" class="inline">
                    <button type="submit" name="test_success" class="bg-green-500 hover:bg-green-600 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                        Test Success Message
                    </button>
                </form>
                
                <form method="POST" class="inline">
                    <button type="submit" name="test_error" class="bg-red-500 hover:bg-red-600 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                        Test Error Message
                    </button>
                </form>
                
                <button onclick="showToast('Custom notification!', 'success', 2000)" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-6 rounded-lg transition-colors">
                    Test Custom JS Message
                </button>
            </div>
            
            <div class="mt-8 p-4 bg-gray-50 rounded-lg">
                <h3 class="font-medium mb-2">Features:</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>✅ Beautiful sliding animation from the right</li>
                    <li>✅ Auto-dismisses after 3 seconds</li>
                    <li>✅ Manual dismiss button</li>
                    <li>✅ Progress bar showing remaining time</li>
                    <li>✅ Responsive design</li>
                    <li>✅ Multiple notifications stack properly</li>
                    <li>✅ Works with PHP session messages</li>
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>