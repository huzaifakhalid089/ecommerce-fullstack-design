<?php
// api/contact_submit.php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit();
}

$user_id = isLoggedIn() ? $_SESSION['user_id'] : null;

try {
    $db = db();
    $stmt = $db->prepare("INSERT INTO contacts (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
    $result = $stmt->execute([$user_id, $name, $email, $subject, $message]);
    
    if ($result) {
        // Notify admin users
        try {
            $stmt2 = $db->prepare("SELECT id FROM users WHERE role = 'admin'");
            $stmt2->execute();
            $admins = $stmt2->fetchAll();
            foreach ($admins as $admin) {
                createNotification(
                    $admin['id'],
                    'general',
                    'New Contact Message',
                    "New contact message from $name: $subject",
                    SITE_URL . '/admin/contacts.php'
                );
            }
        } catch (Exception $e) {
            // Notification failed but message was saved
        }
        
        echo json_encode(['success' => true, 'message' => 'Your message has been sent! We will get back to you soon.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
    }
} catch (PDOException $e) {
    error_log("Contact submit error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
} catch (Exception $e) {
    error_log("Contact submit error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Something went wrong. Please try again.']);
}
?>