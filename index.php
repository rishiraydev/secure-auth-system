<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    $_SESSION['message'] = "Please log in to access this page.";
    $_SESSION['message_type'] = "warning";
    header("Location: login.php");
    exit;
}

$pageTitle = "Dashboard";
require_once __DIR__ . '/includes/header.php';
?>

<div class="w-full max-w-4xl p-8 glass-panel rounded-3xl fade-in mx-4 mt-8">
    <div class="flex justify-between items-center mb-8 border-b border-gray-200 pb-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500">Welcome to your secure account area.</p>
        </div>
        <a href="logout.php" class="bg-red-50 text-red-600 hover:bg-red-100 font-semibold py-2 px-4 rounded-xl transition-colors duration-300 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            Logout
        </a>
    </div>

    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6 mb-8 flex items-start gap-4">
        <div class="bg-blue-600 text-white p-3 rounded-full shadow-md">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        </div>
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Hello, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
            <p class="text-gray-600 mt-1">You are logged in with the email <span class="font-medium text-gray-800"><?php echo htmlspecialchars($_SESSION['email']); ?></span>.</p>
            <p class="text-sm text-green-600 mt-2 flex items-center gap-1 font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Email is verified
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="p-6 border border-gray-100 rounded-2xl bg-white shadow-sm hover:shadow-md transition-shadow">
            <h3 class="text-lg font-semibold mb-2">Secure Platform</h3>
            <p class="text-gray-600 text-sm">Your account is secured with advanced hashing algorithms and OTP email verification for complete peace of mind.</p>
        </div>
        <div class="p-6 border border-gray-100 rounded-2xl bg-white shadow-sm hover:shadow-md transition-shadow">
            <h3 class="text-lg font-semibold mb-2">Plug-and-Play Architecture</h3>
            <p class="text-gray-600 text-sm">Built with modularity in mind. Easily customizable logic and beautifully structured Tailwind CSS frontend.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
