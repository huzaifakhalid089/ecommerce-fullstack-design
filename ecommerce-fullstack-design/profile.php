<?php
// profile.php - User Profile Management (FIXED)
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$page_title = 'My Profile';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user data
try {
    $stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
} catch (Exception $e) {
    $error = 'Error loading profile.';
    $user = [];
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    $country = trim($_POST['country'] ?? 'United States');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($full_name) || empty($email)) {
        $error = 'Name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            // Check if email is already used by another user
            $stmt = db()->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $error = 'This email is already used by another account.';
            } else {
                // Update basic info
                $sql = "UPDATE users SET full_name=?, email=?, phone=?, address=?, city=?, state=?, zip=?, country=? WHERE id=?";
                $params = [$full_name, $email, $phone, $address, $city, $state, $zip, $country, $user_id];
                
                // Handle avatar upload
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                    $avatar = uploadImage($_FILES['avatar'], 'avatars');
                    if ($avatar) {
                        // Delete old avatar
                        if ($user['avatar'] && $user['avatar'] !== 'default-avatar.png' && file_exists(UPLOAD_DIR . 'avatars/' . $user['avatar'])) {
                            unlink(UPLOAD_DIR . 'avatars/' . $user['avatar']);
                        }
                        $sql = "UPDATE users SET full_name=?, email=?, phone=?, address=?, city=?, state=?, zip=?, country=?, avatar=? WHERE id=?";
                        $params = [$full_name, $email, $phone, $address, $city, $state, $zip, $country, $avatar, $user_id];
                    }
                }
                
                // Handle password change
                if (!empty($new_password)) {
                    if (empty($current_password)) {
                        $error = 'Please enter your current password.';
                    } elseif (!password_verify($current_password, $user['password'])) {
                        $error = 'Current password is incorrect.';
                    } elseif ($new_password !== $confirm_password) {
                        $error = 'New passwords do not match.';
                    } elseif (strlen($new_password) < 6) {
                        $error = 'Password must be at least 6 characters.';
                    } else {
                        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                        $sql = "UPDATE users SET full_name=?, email=?, phone=?, address=?, city=?, state=?, zip=?, country=?, password=? WHERE id=?";
                        $params = [$full_name, $email, $phone, $address, $city, $state, $zip, $country, $hashed, $user_id];
                    }
                }
                
                if (empty($error)) {
                    $stmt = db()->prepare($sql);
                    if ($stmt->execute($params)) {
                        // Update session
                        $_SESSION['user_name'] = $full_name;
                        $_SESSION['user_email'] = $email;
                        if (!empty($new_password)) {
                            $success = 'Profile and password updated successfully!';
                        } else {
                            $success = 'Profile updated successfully!';
                        }
                        // Refresh user data
                        $stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
                        $stmt->execute([$user_id]);
                        $user = $stmt->fetch();
                    } else {
                        $error = 'Failed to update profile.';
                    }
                }
            }
        } catch (Exception $e) {
            $error = 'Error updating profile.';
        }
    }
}
?>

<div class="bg-gradient-to-r from-primary-800 to-primary-600 py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-white">My Profile</h1>
        <p class="text-primary-200 mt-1">Manage your account settings</p>
    </div>
</div>

<section class="py-8">
    <div class="container mx-auto px-4">
        <?php if ($error): ?>
        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="bg-green-50 text-green-600 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2 alert">
            <i class="fas fa-check-circle"></i> <?php echo h($success); ?>
        </div>
        <?php endif; ?>
        
        <div class="grid lg:grid-cols-3 gap-6">
            <!-- Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border p-6 text-center">
                    <div class="mb-4">
                        <?php if ($user['avatar'] && file_exists(UPLOAD_DIR . 'avatars/' . $user['avatar'])): ?>
                        <img src="<?php echo UPLOAD_URL . 'avatars/' . h($user['avatar']); ?>" 
                             alt="<?php echo h($user['full_name']); ?>" 
                             class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-primary-100">
                        <?php else: ?>
                        <div class="w-32 h-32 rounded-full mx-auto bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-4xl font-bold">
                            <?php echo strtoupper(substr($user['full_name'] ?? 'U', 0, 1)); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900"><?php echo h($user['full_name'] ?? 'User'); ?></h2>
                    <p class="text-gray-500 text-sm mt-1"><?php echo h($user['email'] ?? ''); ?></p>
                    <p class="text-gray-400 text-xs mt-2">Member since <?php echo date('M Y', strtotime($user['created_at'] ?? 'now')); ?></p>
                </div>
            </div>
            
            <!-- Profile Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border p-6">
                    <form method="POST" enctype="multipart/form-data" class="space-y-6">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Personal Information</h3>
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name *</label>
                                    <input type="text" name="full_name" required value="<?php echo h($user['full_name'] ?? ''); ?>"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address *</label>
                                    <input type="email" name="email" required value="<?php echo h($user['email'] ?? ''); ?>"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number</label>
                                    <input type="tel" name="phone" value="<?php echo h($user['phone'] ?? ''); ?>"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Profile Picture</label>
                                    <input type="file" name="avatar" accept="image/*"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                    <p class="text-xs text-gray-500 mt-1">Max size: 5MB. Allowed: JPG, PNG, GIF, WebP</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Address Information</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
                                    <input type="text" name="address" value="<?php echo h($user['address'] ?? ''); ?>"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">City</label>
                                        <input type="text" name="city" value="<?php echo h($user['city'] ?? ''); ?>"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">State</label>
                                        <input type="text" name="state" value="<?php echo h($user['state'] ?? ''); ?>"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                    </div>
                                </div>
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">ZIP Code</label>
                                        <input type="text" name="zip" value="<?php echo h($user['zip'] ?? ''); ?>"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Country</label>
                                        <input type="text" name="country" value="<?php echo h($user['country'] ?? 'United States'); ?>"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Change Password</h3>
                            <p class="text-sm text-gray-500 mb-4">Leave blank to keep current password</p>
                            <div class="grid md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Password</label>
                                    <input type="password" name="current_password"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                                    <input type="password" name="new_password" minlength="6"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New Password</label>
                                    <input type="password" name="confirm_password" minlength="6"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 outline-none">
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="submit" name="update_profile" class="bg-primary-600 text-white px-6 py-3 rounded-xl hover:bg-primary-700 transition font-medium">
                                <i class="fas fa-save mr-2"></i>Update Profile
                            </button>
                            <a href="orders.php" class="border border-gray-300 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-50 transition">View Orders</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>