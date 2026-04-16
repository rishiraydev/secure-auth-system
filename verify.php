<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($auth->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['verify_email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['verify_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['verify'])) {
        $otp = $_POST['otp'] ?? '';
        
        if (empty($otp)) {
            $_SESSION['message'] = "Please enter the OTP.";
            $_SESSION['message_type'] = "error";
        } else {
            $result = $auth->verifyRegistrationOTP($email, $otp);
            if ($result['status']) {
                unset($_SESSION['verify_email']);
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = "success";
                header("Location: login.php");
                exit;
            } else {
                $_SESSION['message'] = $result['message'];
                $_SESSION['message_type'] = "error";
            }
        }
    } elseif (isset($_POST['resend'])) {
        $result = $auth->resendOTP($email);
        $_SESSION['message'] = $result['message'];
        $_SESSION['message_type'] = $result['status'] ? "success" : "error";
    }
}

$pageTitle = "Verify Email";
require_once __DIR__ . '/includes/header.php';
?>

<div class="w-full max-w-md p-8 glass-panel rounded-3xl fade-in mx-4">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Verify Email</h1>
        <p class="text-gray-500 text-sm">We've sent a 6-digit code to <br><span class="font-semibold text-gray-800"><?php echo htmlspecialchars($email); ?></span></p>
    </div>

    <form method="POST" action="verify.php" class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2 text-center" for="otp">Enter Verification Code</label>
            <input type="text" name="otp" id="otp" required maxlength="6" pattern="\d{6}" autocomplete="off"
                   class="w-full text-center text-3xl tracking-[0.5em] border-b-2 bg-transparent border-gray-300 px-0 py-3 text-gray-900 focus:outline-none focus:border-blue-600 transition-colors placeholder-gray-300"
                   placeholder="------">
        </div>

        <button type="submit" name="verify"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-3 px-4 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
            Verify & Continue
        </button>
    </form>

    <form method="POST" action="verify.php" class="mt-6 text-center">
        <button type="submit" name="resend" class="text-sm text-blue-600 font-medium hover:underline focus:outline-none">
            Didn't receive the code? Resend
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
