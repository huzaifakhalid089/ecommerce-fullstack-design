<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$notification_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($notification_id > 0) {
    markNotificationRead($notification_id);
}

echo json_encode(['success' => true]);
?>