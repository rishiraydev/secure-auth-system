<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($auth->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $fullName = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword)) {
        $_SESSION['message'] = "All fields are required.";
        $_SESSION['message_type'] = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Invalid email format.";
        $_SESSION['message_type'] = "error";
    } elseif (strlen($password) < 8) {
        $_SESSION['message'] = "Password must be at least 8 characters long.";
        $_SESSION['message_type'] = "error";
    } elseif ($password !== $confirmPassword) {
        $_SESSION['message'] = "Passwords do not match.";
        $_SESSION['message_type'] = "error";
    } else {
        $result = $auth->register($fullName, $email, $password);
        if ($result['status']) {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = "success";
            $_SESSION['verify_email'] = $email;
            header("Location: verify.php");
            exit;
        } else {
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = "error";
        }
    }
}

$pageTitle = "Create Account";
require_once __DIR__ . '/includes/header.php';
?>

<div class="w-full max-w-md p-8 glass-panel rounded-3xl fade-in mx-4">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h1>
        <p class="text-gray-500">Join us and experience the premium</p>
    </div>

    <form method="POST" action="register.php" class="space-y-6" id="registerForm" autocomplete="off">
        <div class="relative">
            <input type="text" name="full_name" id="full_name" required placeholder=" " autocomplete="off"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors"
                   value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
            <label for="full_name" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">Full Name</label>
        </div>

        <div class="relative">
            <input type="email" name="email" id="email" required placeholder=" " autocomplete="off"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors"
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            <label for="email" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">Email Address</label>
        </div>

        <div class="relative">
            <input type="password" name="password" id="password" required placeholder=" " minlength="8" autocomplete="new-password"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors">
            <label for="password" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">Password</label>
        </div>

        <div class="relative">
            <input type="password" name="confirm_password" id="confirm_password" required placeholder=" " autocomplete="new-password"
                   class="input-floating peer w-full border-b bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors">
            <label for="confirm_password" class="absolute left-0 top-3 text-gray-500 transition-all duration-300 peer-focus:text-blue-600 cursor-text user-select-none">Confirm Password</label>
            <p id="password-error" class="text-red-500 text-xs mt-1 hidden">Passwords do not match</p>
        </div>

        <button type="submit" name="register" id="submitBtn"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3 px-4 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
            Sign Up
        </button>
    </form>

    <div class="mt-8 text-center text-gray-600 text-sm">
        Already have an account? 
        <a href="login.php" class="text-blue-600 font-semibold hover:underline">Log In</a>
    </div>
</div>

<script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const pwd = document.getElementById('password').value;
        const confirmPwd = document.getElementById('confirm_password').value;
        const errorMsg = document.getElementById('password-error');
        
        if (pwd !== confirmPwd) {
            e.preventDefault();
            errorMsg.classList.remove('hidden');
            document.getElementById('confirm_password').classList.add('border-red-500');
        } else {
            errorMsg.classList.add('hidden');
            document.getElementById('confirm_password').classList.remove('border-red-500');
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
