-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 04:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `session_id`, `product_id`, `quantity`, `created_at`) VALUES
(12, 8, NULL, 14, 2, '2026-06-25 13:45:44'),
(13, 8, NULL, 7, 1, '2026-06-25 13:45:57'),
(14, 10, NULL, 5, 2, '2026-06-25 14:10:04'),
(16, 10, NULL, 4, 2, '2026-06-25 14:10:14');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `parent_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Clothing', 'clothing', 'Trendy and comfortable clothing for all occasions', NULL, NULL, 1, '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(2, 'Shoes', 'shoes', 'Premium footwear for style and comfort', NULL, NULL, 1, '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(3, 'Accessories', 'accessories', 'Complete your look with our accessories', NULL, NULL, 1, '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(4, 'Electronics', 'electronics', 'Latest gadgets and electronic devices', NULL, NULL, 1, '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(7, 'test', 'test', 'test', NULL, NULL, 1, '2026-06-25 12:15:25', '2026-06-25 12:15:25'),
(8, 'test1', 'test1', 'test', NULL, NULL, 1, '2026-06-25 14:23:49', '2026-06-25 14:23:49');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','replied','closed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `user_id`, `name`, `email`, `subject`, `message`, `status`, `created_at`, `updated_at`) VALUES
(3, NULL, 'test1', 'test@gmail.com', 'test', 'test', 'replied', '2026-06-25 12:16:29', '2026-06-25 12:16:58'),
(4, 11, 'test', 'test@gmail.com', 'test', 'test', 'replied', '2026-06-25 14:26:19', '2026-06-25 14:26:44');

-- --------------------------------------------------------

--
-- Table structure for table `contact_replies`
--

CREATE TABLE `contact_replies` (
  `id` int(11) NOT NULL,
  `contact_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `reply_message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_replies`
--

INSERT INTO `contact_replies` (`id`, `contact_id`, `admin_id`, `reply_message`, `created_at`) VALUES
(2, 3, 1, 'okay', '2026-06-25 12:16:58'),
(3, 4, 1, 'okayyy', '2026-06-25 14:26:44');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subscribed` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(500) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `admin_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(5, 1, 1, 'order_placed', 'New Order Placed', 'Order #ORD-C1AAC788-20260625 has been placed by test. Total: $129.58', 'http://localhost/DHC/ecommerce-fullstack-design/admin/orders.php', 0, '2026-06-25 12:13:07'),
(8, 1, NULL, 'general', 'New Contact Message', 'New contact message from test1: test', 'http://localhost/DHC/ecommerce-fullstack-design/admin/contacts.php', 0, '2026-06-25 12:16:29'),
(10, 1, 1, 'order_placed', 'New Order Placed', 'Order #ORD-A515C545-20260625 has been placed by test. Total: $172.78', 'http://localhost/DHC/ecommerce-fullstack-design/admin/orders.php', 0, '2026-06-25 14:22:55'),
(11, 11, NULL, 'order_update', 'Order Placed Successfully', 'Your order #ORD-A515C545-20260625 has been placed successfully. Total: $172.78', 'http://localhost/DHC/ecommerce-fullstack-design/orders.php', 0, '2026-06-25 14:22:55'),
(12, 11, NULL, 'order_update', 'Order Status Updated', 'Your order #ORD-A515C545-2026062 status has been updated to: Processing', 'http://localhost/DHC/ecommerce-fullstack-design/orders.php', 0, '2026-06-25 14:24:52'),
(13, 1, NULL, 'general', 'New Contact Message', 'New contact message from test: test', 'http://localhost/DHC/ecommerce-fullstack-design/admin/contacts.php', 0, '2026-06-25 14:26:19'),
(14, 11, NULL, 'contact_reply', 'Reply to your inquiry', 'Admin has replied to your message: \"test\"', 'http://localhost/DHC/ecommerce-fullstack-design/contact.php', 0, '2026-06-25 14:26:44');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping` decimal(10,2) DEFAULT 0.00,
  `tax` decimal(10,2) DEFAULT 0.00,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT 'cod',
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `shipping_address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total_amount`, `subtotal`, `shipping`, `tax`, `status`, `payment_method`, `payment_status`, `shipping_address`, `notes`, `created_at`, `updated_at`) VALUES
(3, 'ORD-A515C545-2026062', 11, 172.78, 159.98, 0.00, 12.80, 'processing', 'cod', 'pending', 'asd, avc, abc, 2143, United States', '', '2026-06-25 14:22:55', '2026-06-25 14:24:52');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`, `total`) VALUES
(4, 3, 5, 'Wireless Headphones', 2, 79.99, 159.98);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `compare_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(500) NOT NULL,
  `images` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `sku` varchar(50) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `rating` decimal(2,1) DEFAULT 0.0,
  `review_count` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `price`, `compare_price`, `image`, `images`, `description`, `category_id`, `category`, `stock`, `sku`, `featured`, `rating`, `review_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Classic White T-Shirt', 'classic-white-tshirt', 29.99, 39.99, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&h=600&fit=crop', NULL, 'Premium quality 100% organic cotton white t-shirt. Features a comfortable regular fit, reinforced seams, and pre-shrunk fabric. Perfect for casual wear or layering.', 1, 'Clothing', 49, 'CT-001', 1, 3.0, 1, 'active', '2026-06-24 18:03:22', '2026-06-25 08:37:18'),
(2, 'Denim Jacket', 'denim-jacket', 89.99, 119.99, 'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?w=600&h=600&fit=crop', NULL, 'Classic blue denim jacket crafted from premium selvedge denim. Features a modern slim fit, adjustable waist tabs, and signature brass buttons. A timeless wardrobe essential.', 1, 'Clothing', 29, 'CT-002', 1, 4.8, 95, 'active', '2026-06-24 18:03:22', '2026-06-25 08:13:46'),
(3, 'Running Shoes Pro', 'running-shoes-pro', 129.99, 159.99, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop', NULL, 'Professional-grade running shoes featuring advanced AirBoost cushioning technology. Breathable mesh upper, responsive midsole, and durable rubber outsole for maximum performance.', 2, 'Shoes', 25, 'SH-001', 1, 0.0, 0, 'active', '2026-06-24 18:03:22', '2026-06-25 08:37:10'),
(4, 'Leather Backpack', 'leather-backpack', 59.99, 79.99, 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600&h=600&fit=crop', NULL, 'Handcrafted genuine full-grain leather backpack with padded 15.6\" laptop compartment. Features multiple organizer pockets, magnetic snap closure, and adjustable shoulder straps.', 3, 'Accessories', 38, 'AC-001', 1, 4.6, 67, 'active', '2026-06-24 18:03:22', '2026-06-25 12:13:07'),
(5, 'Wireless Headphones', 'wireless-headphones', 79.99, 99.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&h=600&fit=crop', NULL, 'Premium Bluetooth 5.0 wireless headphones with active noise cancellation. Features 30-hour battery life, memory foam ear cushions, and foldable design for portability.', 4, 'Electronics', 33, 'EL-001', 1, 4.5, 2, 'active', '2026-06-24 18:03:22', '2026-06-25 14:25:08'),
(6, 'Casual Hoodie', 'casual-hoodie', 49.99, 64.99, 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=600&h=600&fit=crop', NULL, 'Ultra-soft cotton blend hoodie with brushed fleece interior. Features adjustable drawstring hood, kangaroo pocket, and ribbed cuffs. Available in multiple colors.', 1, 'Clothing', 45, 'CT-003', 1, 4.3, 89, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(7, 'Smart Watch Pro', 'smart-watch-pro', 199.99, 249.99, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&h=600&fit=crop', NULL, 'Advanced smartwatch with 1.4\" AMOLED display, heart rate monitoring, GPS tracking, and 7-day battery life. Water resistant to 50m with 100+ watch faces.', 4, 'Electronics', 20, 'EL-002', 1, 4.6, 445, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(8, 'Aviator Sunglasses', 'aviator-sunglasses', 34.99, 49.99, 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=600&h=600&fit=crop', NULL, 'Classic aviator sunglasses with UV400 protection and polarized lenses. Lightweight titanium frame with adjustable nose pads for all-day comfort.', 3, 'Accessories', 60, 'AC-002', 1, 4.2, 156, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(9, 'Oxford Formal Shoes', 'oxford-formal-shoes', 109.99, 139.99, 'https://images.unsplash.com/photo-1614252369475-531eba835eb1?w=600&h=600&fit=crop', NULL, 'Premium hand-finished Oxford shoes crafted from Italian calf leather. Features Blake stitching, leather sole, and classic round toe design. Perfect for formal occasions.', 2, 'Shoes', 30, 'SH-002', 1, 4.7, 78, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(10, 'Cotton Casual Shorts', 'cotton-casual-shorts', 24.99, 34.99, 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=600&h=600&fit=crop', NULL, 'Breathable 100% cotton shorts with elastic waistband and drawstring. Features side pockets and a relaxed fit for maximum comfort during warm weather.', 1, 'Clothing', 55, 'CT-004', 0, 4.1, 34, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(11, 'Bluetooth Speaker', 'bluetooth-speaker', 45.99, 59.99, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=600&h=600&fit=crop', NULL, 'Portable waterproof Bluetooth speaker (IPX7) with rich 360° sound. Features 12-hour battery life, built-in microphone, and USB-C charging.', 4, 'Electronics', 40, 'EL-003', 1, 4.5, 267, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(12, 'Canvas Tote Bag', 'canvas-tote-bag', 19.99, 29.99, 'https://images.unsplash.com/photo-1544816155-12df9643f363?w=600&h=600&fit=crop', NULL, 'Eco-friendly canvas tote bag with reinforced handles and inner zip pocket. Spacious enough for groceries, books, or beach essentials. Machine washable.', 3, 'Accessories', 100, 'AC-003', 0, 4.0, 23, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(13, 'Sports Cap', 'sports-cap', 14.99, 19.99, 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=600&h=600&fit=crop', NULL, 'Adjustable sports cap with moisture-wicking fabric and curved brim. Features laser-cut ventilation holes and an adjustable snapback closure.', 3, 'Accessories', 80, 'AC-004', 0, 4.3, 45, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(14, 'Ergonomic Laptop Stand', 'ergonomic-laptop-stand', 39.99, 54.99, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=600&h=600&fit=crop', NULL, 'Adjustable aluminum laptop stand with ergonomic design. Features ventilated surface for heat dissipation, non-slip silicone pads, and folds flat for portability.', 4, 'Electronics', 35, 'EL-004', 1, 4.4, 189, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(15, 'Cashmere Winter Scarf', 'cashmere-winter-scarf', 22.99, 34.99, 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=600&h=600&fit=crop', NULL, 'Luxuriously soft cashmere blend winter scarf. Features a classic herringbone pattern with fringed edges. Available in multiple elegant colors.', 3, 'Accessories', 45, 'AC-005', 0, 4.6, 56, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(16, 'Slim Fit Chinos', 'slim-fit-chinos', 44.99, 59.99, 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=600&h=600&fit=crop', NULL, 'Modern slim fit chinos in stretch cotton twill. Features a mid-rise waist, tapered leg, and five-pocket styling. Perfect for smart casual looks.', 1, 'Clothing', 40, 'CT-005', 1, 4.4, 112, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(17, 'Leather Wallet', 'leather-wallet', 39.99, 49.99, 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=600&h=600&fit=crop', NULL, 'Handcrafted genuine leather bifold wallet with RFID blocking technology. Features 6 card slots, 2 bill compartments, and a coin pocket.', 3, 'Accessories', 65, 'AC-006', 1, 4.5, 198, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(18, 'Wireless Earbuds', 'wireless-earbuds', 59.99, 79.99, 'https://images.unsplash.com/photo-1590658268037-6bf12f032f55?w=600&h=600&fit=crop', NULL, 'True wireless earbuds with active noise cancellation and IPX5 water resistance. Features 8-hour playtime, wireless charging case, and crystal-clear call quality.', 4, 'Electronics', 50, 'EL-005', 1, 4.3, 334, 'active', '2026-06-24 18:03:22', '2026-06-24 18:03:22'),
(29, 'test', 'test', 1222.00, NULL, 'http://localhost/DHC/ecommerce-fullstack-design/uploads/products/6a3d1bcd406c7_1782389709.png', NULL, 'test', 7, 'test', 12, NULL, 0, 3.0, 1, 'active', '2026-06-25 12:15:09', '2026-06-25 12:17:14'),
(31, 'test1a', 'test1a', 1222.00, NULL, 'http://localhost/DHC/ecommerce-fullstack-design/uploads/products/6a3d3a1318f99_1782397459.png', NULL, 'abc', 8, 'test1', 12, NULL, 0, 0.0, 0, 'active', '2026-06-25 14:24:19', '2026-06-25 14:24:28');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `status`, `created_at`) VALUES
(1, 1, 1, 5, 'Best t-shirt I have ever bought! The fabric is incredibly soft and fits perfectly.', 'rejected', '2026-06-24 18:03:22'),
(2, 2, 1, 4, 'Great quality denim jacket. Looks stylish and feels durable. Runs slightly large.', 'approved', '2026-06-24 18:03:22'),
(3, 3, 1, 5, 'Amazing running shoes! Very comfortable for long distances. Highly recommend.', 'rejected', '2026-06-24 18:03:22'),
(4, 5, 1, 4, 'Excellent sound quality and noise cancellation. Battery life is impressive.', 'approved', '2026-06-24 18:03:22'),
(5, 7, 1, 5, 'This smartwatch is incredible! So many features and the battery lasts all week.', 'approved', '2026-06-24 18:03:22'),
(12, 5, 11, 5, 'Good', 'approved', '2026-06-25 14:19:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'United States',
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `city`, `state`, `zip`, `country`, `avatar`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@gmail.com', '$2a$12$iPUgy/mfwni9UsjX7VxjHOxbAmBSAqGY347jQenVo/y00Bv3Lkppu', '+1 (555) 000-0000', NULL, NULL, NULL, NULL, 'United States', 'default-avatar.png', 'admin', '2026-06-24 18:03:22', '2026-06-25 12:06:53'),
(3, 'abc', 'abc@gmail.com', '$2y$10$D9xduKJxt1GbxeLCpuZrj.W7RiQn62cNrhW2JzU4v7j49jKuLCrcO', '0312567896', 'test', 'test', 'test', '123', 'United States', 'default-avatar.png', 'user', '2026-06-25 07:51:06', '2026-06-25 10:49:19'),
(11, 'test', 'test@gmail.com', '$2y$10$yR1PcLWoSQfMrJWbO9w8Yepa73d9RcSEtuvpUSpjLASt10kzYiZ36', '0315265656', 'asd', 'avc', 'abc', '2143', 'United States', 'default-avatar.png', 'user', '2026-06-25 14:19:26', '2026-06-25 14:23:20');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_session` (`session_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_parent` (`parent_id`),
  ADD KEY `idx_active` (`is_active`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `contact_replies`
--
ALTER TABLE `contact_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_id` (`contact_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `idx_read` (`is_read`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_order_number` (`order_number`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_featured` (`featured`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_price` (`price`);
ALTER TABLE `products` ADD FULLTEXT KEY `idx_search` (`name`,`description`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review` (`product_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_product` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_replies`
--
ALTER TABLE `contact_replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contact_replies`
--
ALTER TABLE `contact_replies`
  ADD CONSTRAINT `contact_replies_ibfk_1` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contact_replies_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
