<?php
// api/contact_reply.php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check admin access
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$contact_id = isset($_POST['contact_id']) ? (int)$_POST['contact_id'] : 0;
$reply_message = trim($_POST['reply_message'] ?? '');

if ($contact_id <= 0 || empty($reply_message)) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit();
}

try {
    $db = db();
    $admin_id = $_SESSION['user_id'];
    
    // Check if contact exists
    $stmt = $db->prepare("SELECT * FROM contacts WHERE id = ?");
    $stmt->execute([$contact_id]);
    $contact = $stmt->fetch();
    
    if (!$contact) {
        echo json_encode(['success' => false, 'message' => 'Contact not found']);
        exit();
    }
    
    $db->beginTransaction();
    
    // Insert reply
    $stmt = $db->prepare("INSERT INTO contact_replies (contact_id, admin_id, reply_message) VALUES (?, ?, ?)");
    $result = $stmt->execute([$contact_id, $admin_id, $reply_message]);
    
    if (!$result) {
        throw new Exception('Failed to save reply');
    }
    
    // Update contact status
    $stmt = $db->prepare("UPDATE contacts SET status = 'replied' WHERE id = ?");
    $result = $stmt->execute([$contact_id]);
    
    if (!$result) {
        throw new Exception('Failed to update contact status');
    }
    
    // Notify the user who submitted the contact
    if ($contact && $contact['user_id']) {
        try {
            createNotification(
                $contact['user_id'],
                'contact_reply',
                'Reply to your inquiry',
                "Admin has replied to your message: \"{$contact['subject']}\"",
                SITE_URL . '/contact.php'
            );
        } catch (Exception $e) {
            // Notification failed but reply was saved
        }
    }
    
    $db->commit();
    
    echo json_encode(['success' => true, 'message' => 'Reply sent successfully!']);
    
} catch (PDOException $e) {
    if (isset($db)) $db->rollBack();
    error_log("Contact reply error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    if (isset($db)) $db->rollBack();
    error_log("Contact reply error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>