<?php
// Run this file once to initialize the database
// Access: http://localhost/DHC/ecommerce-fullstack-design/init-db.php

$host = 'localhost';
$user = 'root';
$pass = '';

// Connect without database
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read and execute SQL file
$sql = file_get_contents(__DIR__ . '/database.sql');
if ($conn->multi_query($sql)) {
    echo "<h2 style='color: green; font-family: Arial;'>✅ Database Initialized Successfully!</h2>";
    echo "<p style='font-family: Arial;'>Database <strong>ecommerce_db</strong> created with:</p>";
    echo "<ul style='font-family: Arial;'>";
    echo "<li>18 sample products</li>";
    echo "<li>1 admin user (admin@ecommerce.com / admin123)</li>";
    echo "<li>1 sample user (john@example.com / user123)</li>";
    echo "<li>Tables: users, products, cart, orders, order_items, wishlist, reviews, contacts, contact_replies, notifications, newsletter</li>";
    echo "<li>New features: Wishlist, Contact Page, Notifications, Order Management</li>";
    echo "</ul>";
    echo "<p style='font-family: Arial;'><a href='index.php' style='color: #4f46e5;'>Go to Homepage →</a></p>";
} else {
    echo "<h2 style='color: red; font-family: Arial;'>❌ Error: " . $conn->error . "</h2>";
}

$conn->close();
?>