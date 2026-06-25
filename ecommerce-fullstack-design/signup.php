<?php
// signup.php
session_start();
ob_start(); // Start output buffering to allow redirects
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/index.php');
    } else {
        header('Location: ' . SITE_URL . '/index.php');
    }
    exit();
}

$page_title = 'Sign Up';

// Handle signup form submission BEFORE including header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $country = trim($_POST['country'] ?? 'United States');
    
    // Save form data to session for persistence after refresh
    $_SESSION['signup_form'] = [
        'full_name' => $full_name,
        'email' => $email,
        'phone' => $phone,
        'address' => $address,
        'city' => $city,
        'state' => $state,
        'zip' => $zip,
        'country' => $country
    ];
    
    if (empty($full_name) || empty($email) || empty($password)) {
        $_SESSION['signup_error'] = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['signup_error'] = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $_SESSION['signup_error'] = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $_SESSION['signup_error'] = 'Password must be at least 6 characters.';
    } else {
        try {
            // Check if email exists
            $stmt = db()->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $_SESSION['signup_error'] = 'An account with this email already exists.';
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = db()->prepare("INSERT INTO users (full_name, email, password, phone, address, city, state, zip, country, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'user')");
                if ($stmt->execute([$full_name, $email, $hashed, $phone, $address, $city, $state, $zip, $country])) {
                    unset($_SESSION['signup_form']);
                    setSuccess('Account created successfully! You can now log in.');
                    header('Location: ' . SITE_URL . '/login.php?registered=1');
                    exit();
                } else {
                    $_SESSION['signup_error'] = 'Something went wrong. Please try again.';
                }
            }
        } catch (Exception $e) {
            $_SESSION['signup_error'] = 'Something went wrong. Please try again.';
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
            <h2 class="text-2xl font-bold text-gray-900 mt-6">Create Account</h2>
            <p class="text-gray-500 mt-1">Join us and start shopping</p>
        </div>

        <?php 
        // Get signup data and error from session (persists after refresh)
        $signup_data = $_SESSION['signup_form'] ?? [];
        $signup_error = $_SESSION['signup_error'] ?? '';
        unset($_SESSION['signup_error']);
        ?>
        
        <?php if ($signup_error): ?>
        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo h($signup_error); ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name *</label>
                <input type="text" name="full_name" required value="<?php echo h($signup_data['full_name'] ?? ''); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address *</label>
                <input type="email" name="email" required value="<?php echo h($signup_data['email'] ?? ''); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                <input type="tel" name="phone" value="<?php echo h($signup_data['phone'] ?? ''); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
                <input type="text" name="address" value="<?php echo h($signup_data['address'] ?? ''); ?>"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">City</label>
                    <input type="text" name="city" value="<?php echo h($signup_data['city'] ?? ''); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">State</label>
                    <input type="text" name="state" value="<?php echo h($signup_data['state'] ?? ''); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">ZIP Code</label>
                    <input type="text" name="zip" value="<?php echo h($signup_data['zip'] ?? ''); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Country</label>
                    <input type="text" name="country" value="<?php echo h($signup_data['country'] ?? 'United States'); ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Password *</label>
                <div class="relative">
                    <input type="password" name="password" id="signupPassword" required minlength="6"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none pr-12">
                    <button type="button" class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600" data-target="signupPassword">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password *</label>
                <input type="password" name="confirm_password" required minlength="6"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <button type="submit" class="w-full bg-primary-600 text-white py-3.5 rounded-xl font-bold hover:bg-primary-700 transition-all shadow-lg shadow-primary-600/20">
                <i class="fas fa-user-plus mr-2"></i> Create Account
            </button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-6">
            Already have an account? 
            <a href="<?php echo SITE_URL; ?>/login.php" class="text-primary-600 hover:underline font-semibold">Sign in</a>
        </p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</parameter>
</write_to_file>