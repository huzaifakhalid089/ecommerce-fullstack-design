<?php
// login.php - Fixed redirect issue
session_start();
ob_start(); // Start output buffering to allow redirects
require_once 'includes/config.php';
require_once 'includes/functions.php';

// If already logged in, redirect based on role
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/index.php');
    } else {
        header('Location: ' . SITE_URL . '/index.php');
    }
    exit();
}

$page_title = 'Login';

// Handle login form submission BEFORE including header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = 'Please fill in all fields.';
        $_SESSION['login_email'] = $email; // Save email to refill form
    } else {
        try {
            $stmt = db()->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if (!$user) {
                $_SESSION['login_error'] = 'email_error'; // Specific error type
                $_SESSION['login_email'] = $email;
            } elseif (!password_verify($password, $user['password'])) {
                $_SESSION['login_error'] = 'password_error'; // Specific error type
                $_SESSION['login_email'] = $email;
            } else {
                // Successful login - set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                // Merge guest cart if any
                if (function_exists('mergeGuestCart')) {
                    mergeGuestCart();
                }
                
                // Check for redirect after login
                $redirect = $_SESSION['redirect_after_login'] ?? '';
                unset($_SESSION['redirect_after_login']);
                
                // Role-based redirect
                if ($user['role'] === 'admin') {
                    header('Location: ' . SITE_URL . '/admin/index.php');
                } elseif (!empty($redirect)) {
                    // Ensure redirect URL is valid
                    if (strpos($redirect, 'http') === 0) {
                        header('Location: ' . $redirect);
                    } else {
                        header('Location: ' . SITE_URL . '/' . ltrim($redirect, '/'));
                    }
                } else {
                    header('Location: ' . SITE_URL . '/index.php');
                }
                exit();
            }
        } catch (Exception $e) {
            $_SESSION['login_error'] = 'Something went wrong. Please try again.';
            $_SESSION['login_email'] = $email;
        }
    }
}

// Include header AFTER processing
include 'includes/header.php';
ob_end_flush();
?>

<section class="min-h-screen flex items-center justify-center py-12 bg-gray-50">
    <div class="bg-white rounded-2xl shadow-xl border max-w-md w-full mx-4 p-8" data-aos="fade-up">
        <div class="text-center mb-8">
            <a href="<?php echo SITE_URL; ?>/index.php" class="text-2xl font-bold text-gray-900 inline-flex items-center gap-2">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center">
                    <i class="fas fa-store text-white"></i>
                </div>
                <?php echo SITE_NAME; ?>
            </a>
            <h2 class="text-2xl font-bold text-gray-900 mt-6">Welcome Back</h2>
            <p class="text-gray-500 mt-1">Sign in to your account</p>
        </div>

        <?php if (isset($_SESSION['login_error'])): 
            $error = $_SESSION['login_error'];
            unset($_SESSION['login_error']);
        ?>
        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">
            <i class="fas fa-exclamation-circle"></i> 
            <?php if ($error === 'email_error'): ?>
                Invalid email address. Please check your email or create a new account.
            <?php elseif ($error === 'password_error'): ?>
                Incorrect password. Please try again.
            <?php else: ?>
                <?php echo h($error); ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['registered']) && $_GET['registered'] == 1): ?>
        <div class="bg-green-50 text-green-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">
            <i class="fas fa-check-circle"></i> Account created successfully! Please login.
        </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo SITE_URL; ?>/login.php" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
            <input type="email" name="email" required value="<?php echo h($_SESSION['login_email'] ?? ''); unset($_SESSION['login_email']); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="loginPassword" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none pr-12">
                    <button type="button" class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600" data-target="loginPassword">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500 w-4 h-4">
                    <span class="text-sm text-gray-600">Remember me</span>
                </label>
                <a href="#" class="text-sm text-primary-600 hover:underline font-medium">Forgot password?</a>
            </div>
            <button type="submit" class="w-full bg-primary-600 text-white py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg shadow-primary-600/20">
                <i class="fas fa-sign-in-alt mr-2"></i> Sign In
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Don't have an account? 
            <a href="<?php echo SITE_URL; ?>/signup.php" class="text-primary-600 hover:underline font-semibold">Create one</a>
        </p>
        <div class="mt-6 pt-6 border-t text-center">
            <p class="text-xs text-gray-400">👑 Admin: admin@ecommerce.com / admin123</p>
            <p class="text-xs text-gray-400">👤 User: john@example.com / user123</p>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Show toast if registered
    <?php if (isset($_GET['registered']) && $_GET['registered'] == 1): ?>
    showToast('success', 'Account created successfully! Please login.');
    <?php endif; ?>
});
</script>

<?php include 'includes/footer.php'; ?>
</parameter>
</write_to_file>