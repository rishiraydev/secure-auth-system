<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($auth->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $_SESSION['message'] = "All fields are required.";
        $_SESSION['message_type'] = "error";
    } else {
        $result = $auth->login($email, $password);
        if ($result['status']) {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = "success";
            header("Location: index.php");
            exit;
        } else {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = "error";
            if (isset($result['not_verified']) && $result['not_verified'] === true) {
                $_SESSION['verify_email'] = $email;
                header("Location: verify.php");
                exit;
            }
        }
    }
}

$pageTitle = "Login";
require_once __DIR__ . '/includes/header.php';
?>

<div class="w-full max-w-md p-8 glass-panel rounded-3xl fade-in mx-4">
    <div class="text-center mb-10">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 mb-4 shadow-inner">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h1>
        <p class="text-gray-500">Sign in to continue securely</p>
    </div>

    <form method="POST" action="login.php" class="space-y-6" autocomplete="off">
        <div class="relative">
            <input type="email" name="email" id="email" required placeholder=" " autocomplete="off"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors"
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            <label for="email" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">Email Address</label>
        </div>

        <div class="relative">
            <input type="password" name="password" id="password" required placeholder=" " autocomplete="new-password"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors">
            <label for="password" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">Password</label>
        </div>

        <div class="flex items-center justify-end">
            <a href="forgot-password.php" class="text-sm font-medium text-blue-600 hover:underline">Forgot password?</a>
        </div>

        <button type="submit" name="login"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3 px-4 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
            Sign In
        </button>
    </form>

    <div class="mt-8 text-center text-gray-600 text-sm">
        Don't have an account? 
        <a href="register.php" class="text-blue-600 font-semibold hover:underline">Create an account</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
