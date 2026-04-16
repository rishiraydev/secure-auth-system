<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($auth->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['request_reset'])) {
    $email = $_POST['email'] ?? '';
    
    if (empty($email)) {
        $_SESSION['message'] = "Please enter your email address.";
        $_SESSION['message_type'] = "error";
    } else {
        $result = $auth->requestPasswordReset($email);
        $_SESSION['message'] = $result['message'];
        $_SESSION['message_type'] = "success"; // Even if it fails internally to hide users, we show success
        if ($result['status']) {
            $_SESSION['reset_email'] = $email;
            header("Location: reset-password.php");
            exit;
        }
    }
}

$pageTitle = "Forgot Password";
require_once __DIR__ . '/includes/header.php';
?>

<div class="w-full max-w-md p-8 glass-panel rounded-3xl fade-in mx-4">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Forgot Password?</h1>
        <p class="text-gray-500 text-sm">No worries, we'll send you reset instructions.</p>
    </div>

    <form method="POST" action="forgot-password.php" class="space-y-6" autocomplete="off">
        <div class="relative">
            <input type="email" name="email" id="email" required placeholder=" " autocomplete="off"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors"
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            <label for="email" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">Email Address</label>
        </div>

        <button type="submit" name="request_reset"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3 px-4 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
            Reset Password
        </button>
    </form>

    <div class="mt-8 text-center text-gray-600 text-sm">
        <a href="login.php" class="text-blue-600 font-semibold hover:underline flex items-center justify-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to log in
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
