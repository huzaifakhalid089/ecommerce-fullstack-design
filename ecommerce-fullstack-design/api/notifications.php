<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

switch ($action) {
    case 'list':
        $notifications = getUserNotifications(10);
        $unread_count = getUnreadNotificationCount();
        echo json_encode([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unread_count
        ]);
        break;
        
    case 'mark_read':
        $notification_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($notification_id > 0) {
            markNotificationRead($notification_id);
        }
        echo json_encode(['success' => true]);
        break;
        
    case 'mark_all_read':
        markAllNotificationsRead();
        echo json_encode(['success' => true]);
        break;
        
    case 'count':
        echo json_encode([
            'success' => true,
            'count' => getUnreadNotificationCount()
        ]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>