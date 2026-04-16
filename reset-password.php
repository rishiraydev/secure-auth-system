<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($auth->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot-password.php");
    exit;
}

$email = $_SESSION['reset_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset'])) {
    $otp = $_POST['otp'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($otp) || empty($password) || empty($confirmPassword)) {
        $_SESSION['message'] = "All fields are required.";
        $_SESSION['message_type'] = "error";
    } elseif (strlen($password) < 8) {
        $_SESSION['message'] = "Password must be at least 8 characters long.";
        $_SESSION['message_type'] = "error";
    } elseif ($password !== $confirmPassword) {
        $_SESSION['message'] = "Passwords do not match.";
        $_SESSION['message_type'] = "error";
    } else {
        $result = $auth->resetPassword($email, $otp, $password);
        if ($result['status']) {
            unset($_SESSION['reset_email']);
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = "success";
            header("Location: login.php");
            exit;
        } else {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = "error";
        }
    }
}

$pageTitle = "Reset Password";
require_once __DIR__ . '/includes/header.php';
?>

<div class="w-full max-w-md p-8 glass-panel rounded-3xl fade-in mx-4">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Set New Password</h1>
        <p class="text-gray-500 text-sm">Your new password must be different from previously used passwords.</p>
    </div>

    <form method="POST" action="reset-password.php" class="space-y-6" id="resetForm" autocomplete="off">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="otp">Reset Code (OTP)</label>
            <input type="text" name="otp" id="otp" required maxlength="6" pattern="\d{6}" autocomplete="off"
                   class="w-full text-center text-2xl tracking-[0.25em] border-b bg-transparent border-gray-300 px-0 py-2 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors"
                   placeholder="------">
        </div>

        <div class="relative">
            <input type="password" name="password" id="password" required placeholder=" " minlength="8" autocomplete="new-password"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors">
            <label for="password" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">New Password</label>
        </div>

        <div class="relative">
            <input type="password" name="confirm_password" id="confirm_password" required placeholder=" " autocomplete="new-password"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors">
            <label for="confirm_password" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">Confirm New Password</label>
            <p id="password-error" class="text-red-500 text-xs mt-1 hidden">Passwords do not match</p>
        </div>

        <button type="submit" name="reset"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3 px-4 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
            Reset Password
        </button>
    </form>
</div>

<script>
    document.getElementById('resetForm').addEventListener('submit', function(e) {
        const pwd = document.getElementById('password').value;
        const confirmPwd = document.getElementById('confirm_password').value;
        const errorMsg = document.getElementById('password-error');
        
        if (pwd !== confirmPwd) {
            e.preventDefault();
            errorMsg.classList.remove('hidden');
            document.getElementById('confirm_password').classList.add('border-red-500');
        }
    });

    document.getElementById('confirm_password').addEventListener('input', function() {
        if(this.value === document.getElementById('password').value) {
            document.getElementById('password-error').classList.add('hidden');
            this.classList.remove('border-red-500');
        }
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
