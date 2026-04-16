<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../vendor/autoload.php'; // PHPMailer via Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Auth {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Clean and validate input
     */
    public function cleanInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    /**
     * Generate 6-digit OTP
     */
    private function generateOTP() {
        return sprintf("%06d", mt_rand(1, 999999));
    }

    /**
     * Send Email using PHPMailer
     */
    public function sendEmail($to, $subject, $body) {
        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = SMTP_SECURE;
            $mail->Port       = SMTP_PORT;

            //Recipients
            $mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);
            $mail->addAddress($to);

            //Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
    }

    /**
     * Register a new user
     */
    public function register($fullName, $email, $password) {
        $fullName = $this->cleanInput($fullName);
        $email = $this->cleanInput($email);
        
        // Check if email exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            return ['status' => false, 'message' => 'Email address already exists.'];
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        // Generate OTP
        $otp = $this->generateOTP();
        $expiresAt = date("Y-m-d H:i:s", strtotime("+" . OTP_EXPIRY_MINUTES . " minutes"));

        // Insert into database
        $stmt = $this->db->prepare("INSERT INTO users (full_name, email, password, otp_code, otp_expires_at) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$fullName, $email, $hashedPassword, $otp, $expiresAt])) {
            // Send OTP email
            $subject = "Welcome! Verify your email address";
            $message = "<h2>Hello $fullName,</h2><p>Your OTP for account verification is: <strong>$otp</strong></p><p>This OTP is valid for " . OTP_EXPIRY_MINUTES . " minutes.</p>";
            
            $this->sendEmail($email, $subject, $message);
            
            return ['status' => true, 'message' => 'Registration successful. Please check your email for the OTP.'];
        }
        return ['status' => false, 'message' => 'Something went wrong. Please try again.'];
    }

    /**
     * Verify OTP for Registration
     */
    public function verifyRegistrationOTP($email, $otp) {
        $email = $this->cleanInput($email);
        $otp = $this->cleanInput($otp);

        $stmt = $this->db->prepare("SELECT id, otp_expires_at FROM users WHERE email = ? AND otp_code = ?");
        $stmt->execute([$email, $otp]);
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            $expiresAt = strtotime($user['otp_expires_at']);
            
            if (time() > $expiresAt) {
                return ['status' => false, 'message' => 'OTP has expired. Please request a new one.'];
            }

            // Update user as verified
            $updateStmt = $this->db->prepare("UPDATE users SET is_verified = 1, otp_code = NULL, otp_expires_at = NULL WHERE id = ?");
            if ($updateStmt->execute([$user['id']])) {
                return ['status' => true, 'message' => 'Email verified successfully. You can now login.'];
            }
        }
        return ['status' => false, 'message' => 'Invalid OTP code.'];
    }

    /**
     * Resend Registration OTP
     */
    public function resendOTP($email) {
        $email = $this->cleanInput($email);
        
        $stmt = $this->db->prepare("SELECT full_name, is_verified FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() == 0) {
            return ['status' => false, 'message' => 'Email not found.'];
        }

        $user = $stmt->fetch();
        if ($user['is_verified'] == 1) {
            return ['status' => false, 'message' => 'Email is already verified.'];
        }

        $otp = $this->generateOTP();
        $expiresAt = date("Y-m-d H:i:s", strtotime("+" . OTP_EXPIRY_MINUTES . " minutes"));

        $updateStmt = $this->db->prepare("UPDATE users SET otp_code = ?, otp_expires_at = ? WHERE email = ?");
        if ($updateStmt->execute([$otp, $expiresAt, $email])) {
            $subject = "Your New OTP Code";
            $message = "<h2>Hello {$user['full_name']},</h2><p>Your new OTP for account verification is: <strong>$otp</strong></p><p>This OTP is valid for " . OTP_EXPIRY_MINUTES . " minutes.</p>";
            $this->sendEmail($email, $subject, $message);
            return ['status' => true, 'message' => 'A new OTP has been sent to your email.'];
        }
        return ['status' => false, 'message' => 'Failed to send OTP.'];
    }

    /**
     * Login User
     */
    public function login($email, $password) {
        $email = $this->cleanInput($email);

        $stmt = $this->db->prepare("SELECT id, full_name, password, is_verified FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            
            if (password_verify($password, $user['password'])) {
                if ($user['is_verified'] == 0) {
                    return ['status' => false, 'message' => 'Please verify your email first.', 'not_verified' => true];
                }

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $email;
                $_SESSION['logged_in'] = true;

                return ['status' => true, 'message' => 'Login successful.'];
            }
        }
        return ['status' => false, 'message' => 'Invalid email or password.'];
    }

    /**
     * Request Password Reset (Forgot Password)
     */
    public function requestPasswordReset($email) {
        $email = $this->cleanInput($email);

        $stmt = $this->db->prepare("SELECT id, full_name FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            $otp = $this->generateOTP();
            $expiresAt = date("Y-m-d H:i:s", strtotime("+" . OTP_EXPIRY_MINUTES . " minutes"));

            $updateStmt = $this->db->prepare("UPDATE users SET reset_otp = ?, reset_expires_at = ? WHERE id = ?");
            if ($updateStmt->execute([$otp, $expiresAt, $user['id']])) {
                $subject = "Password Reset OTP";
                $message = "<h2>Hello {$user['full_name']},</h2><p>Your OTP to reset your password is: <strong>$otp</strong></p><p>This OTP is valid for " . OTP_EXPIRY_MINUTES . " minutes.</p>";
                $this->sendEmail($email, $subject, $message);
                
                return ['status' => true, 'message' => 'An OTP has been sent to your email address.'];
            }
        }
        return ['status' => false, 'message' => 'If the email exists, an OTP has been sent.']; // Generic message for security
    }

    /**
     * Reset Password
     */
    public function resetPassword($email, $otp, $newPassword) {
        $email = $this->cleanInput($email);
        $otp = $this->cleanInput($otp);

        $stmt = $this->db->prepare("SELECT id, reset_expires_at FROM users WHERE email = ? AND reset_otp = ?");
        $stmt->execute([$email, $otp]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            $expiresAt = strtotime($user['reset_expires_at']);
            
            if (time() > $expiresAt) {
                return ['status' => false, 'message' => 'OTP has expired.'];
            }

            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            
            $updateStmt = $this->db->prepare("UPDATE users SET password = ?, reset_otp = NULL, reset_expires_at = NULL WHERE id = ?");
            if ($updateStmt->execute([$hashedPassword, $user['id']])) {
                return ['status' => true, 'message' => 'Password reset successfully. You can now login.'];
            }
        }
        return ['status' => false, 'message' => 'Invalid or expired OTP.'];
    }

    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
}
$auth = new Auth();
